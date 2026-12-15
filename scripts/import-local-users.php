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

    $encoded = getenv('LOCAL_USERS_JSON_B64');

    if (!$encoded) {
        throw new RuntimeException('User export secret is missing.');
    }

    $json = base64_decode($encoded, true);

    if ($json === false) {
        throw new RuntimeException('User export is not valid Base64.');
    }

    $users = json_decode($json, true, 512, JSON_THROW_ON_ERROR);

    if (count($users) !== 24) {
        throw new RuntimeException('Expected 24 exported users.');
    }

    DB::transaction(function () use ($users) {
        $existingUsers = DB::table('users')->orderBy('id')->get(['id']);

        if ($existingUsers->count() !== 1 || (int) $existingUsers[0]->id !== 1) {
            throw new RuntimeException(
                'Production user records have changed. Import stopped safely.'
            );
        }

        $emails = array_column($users, 'email');

        if (count(array_unique($emails)) !== 24) {
            throw new RuntimeException('Duplicate emails found in local export.');
        }

        $emailConflicts = DB::table('users')
            ->whereIn('email', $emails)
            ->count();

        if ($emailConflicts > 0) {
            throw new RuntimeException(
                'Some local email addresses already exist in production.'
            );
        }

        foreach ($users as $user) {
            $user['id'] = (int) $user['id'] + 1;

            DB::table('users')->insert($user);
        }

        DB::statement(
            "SELECT setval(pg_get_serial_sequence('users', 'id'), (SELECT MAX(id) FROM users))"
        );
    });

    echo "SUCCESS: Imported 24 users. Existing production user preserved.\n";
} catch (Throwable $e) {
    fwrite(STDERR, "IMPORT STOPPED: " . $e->getMessage() . "\n");
    exit(1);
}
