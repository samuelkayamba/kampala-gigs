<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

try {
    if (DB::connection()->getDriverName() !== 'pgsql') {
        throw new RuntimeException('Import must run against PostgreSQL.');
    }

    $encoded = getenv('LOCAL_LISTINGS_JSON_B64');

    if (!$encoded) {
        throw new RuntimeException('Listings export secret is missing.');
    }

    $json = base64_decode($encoded, true);

    if ($json === false) {
        throw new RuntimeException('Listings export is not valid Base64.');
    }

    $listings = json_decode($json, true, 512, JSON_THROW_ON_ERROR);

    if (count($listings) !== 23) {
        throw new RuntimeException('Expected 23 exported listings.');
    }

    DB::transaction(function () use ($listings) {
        if (DB::table('users')->count() !== 25) {
            throw new RuntimeException('Expected 25 production users. Import stopped.');
        }

        if (DB::table('listings')->count() !== 0) {
            throw new RuntimeException('Production listings table is not empty.');
        }

        $listingIds = [];
        $ownerIds = [];

        foreach ($listings as $listing) {
            if (!isset($listing['id'])) {
                throw new RuntimeException('A listing has no ID.');
            }

            $listingIds[] = (int) $listing['id'];

            if ($listing['user_id'] !== null) {
                $ownerIds[] = (int) $listing['user_id'];
            }
        }

        if (count(array_unique($listingIds)) !== 23) {
            throw new RuntimeException('Duplicate listing IDs detected.');
        }

        $uniqueOwnerIds = array_unique($ownerIds);

        if (count($uniqueOwnerIds) > 0 &&
            DB::table('users')->whereIn('id', $uniqueOwnerIds)->count()
                !== count($uniqueOwnerIds)) {
            throw new RuntimeException('Some listing owners do not exist in production.');
        }

        foreach ($listings as $listing) {
            // PostgreSQL requires an actual timestamp or NULL, not an empty string.
            if (empty($listing['featured_until'])) {
                $listing['featured_until'] = null;
            }

            DB::table('listings')->insert($listing);
        }

        DB::statement(
            "SELECT setval(pg_get_serial_sequence('listings', 'id'), (SELECT MAX(id) FROM listings))"
        );
    });

    echo "SUCCESS: Imported 23 listings with their employer ownership preserved.\n";
} catch (Throwable $e) {
    fwrite(STDERR, "IMPORT STOPPED: " . $e->getMessage() . "\n");
    exit(1);
}
