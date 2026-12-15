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

    $encoded = getenv('LOCAL_RELATED_JSON_B64');

    if (!$encoded) {
        throw new RuntimeException('Related records export secret is missing.');
    }

    $json = base64_decode($encoded, true);

    if ($json === false) {
        throw new RuntimeException('Export is not valid Base64.');
    }

    $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);

    $applications = $data['applications'] ?? [];
    $payments = $data['payments'] ?? [];

    if (count($applications) !== 4) {
        throw new RuntimeException('Expected exactly 4 job applications.');
    }

    if (count($payments) !== 23) {
        throw new RuntimeException('Expected exactly 23 payment records.');
    }

    DB::transaction(function () use ($applications, $payments) {
        if (DB::table('users')->count() !== 25) {
            throw new RuntimeException('Expected 25 production users.');
        }

        if (DB::table('listings')->count() !== 23) {
            throw new RuntimeException('Expected 23 production listings.');
        }

        if (DB::table('job_applications')->count() !== 0) {
            throw new RuntimeException('Production job applications table is not empty.');
        }

        if (DB::table('payments')->count() !== 0) {
            throw new RuntimeException('Production payments table is not empty.');
        }

        // Validate application IDs and relationships.
        $applicationIds = [];

        foreach ($applications as $application) {
            if (!isset($application['id'], $application['user_id'], $application['listing_id'])) {
                throw new RuntimeException('An application is missing required IDs.');
            }

            $applicationIds[] = (int) $application['id'];

            if (!DB::table('users')->where('id', $application['user_id'])->exists()) {
                throw new RuntimeException('An application references a missing user.');
            }

            if (!DB::table('listings')->where('id', $application['listing_id'])->exists()) {
                throw new RuntimeException('An application references a missing listing.');
            }
        }

        if (count(array_unique($applicationIds)) !== 4) {
            throw new RuntimeException('Duplicate application IDs detected.');
        }

        // Validate payment IDs and relationships.
        $paymentIds = [];

        foreach ($payments as $payment) {
            if (!isset($payment['id'], $payment['user_id'], $payment['listing_id'])) {
                throw new RuntimeException('A payment is missing required IDs.');
            }

            $paymentIds[] = (int) $payment['id'];

            if (!DB::table('users')->where('id', $payment['user_id'])->exists()) {
                throw new RuntimeException('A payment references a missing user.');
            }

            if (!DB::table('listings')->where('id', $payment['listing_id'])->exists()) {
                throw new RuntimeException('A payment references a missing listing.');
            }
        }

        if (count(array_unique($paymentIds)) !== 23) {
            throw new RuntimeException('Duplicate payment IDs detected.');
        }

        // Import job applications.
        foreach ($applications as $application) {
            foreach (['created_at', 'updated_at'] as $column) {
                if (isset($application[$column]) && $application[$column] === '') {
                    $application[$column] = null;
                }
            }

            DB::table('job_applications')->insert($application);
        }

        // Import payments without changing their statuses.
        foreach ($payments as $payment) {
            foreach (['created_at', 'updated_at', 'paid_at'] as $column) {
                if (isset($payment[$column]) && $payment[$column] === '') {
                    $payment[$column] = null;
                }
            }

            DB::table('payments')->insert($payment);
        }

        // Synchronize PostgreSQL ID sequences.
        DB::statement(
            "SELECT setval(pg_get_serial_sequence('job_applications', 'id'), (SELECT MAX(id) FROM job_applications))"
        );

        DB::statement(
            "SELECT setval(pg_get_serial_sequence('payments', 'id'), (SELECT MAX(id) FROM payments))"
        );
    });

    echo "SUCCESS: Imported 4 job applications and 23 payments.\n";
    echo "Payment statuses were preserved.\n";

} catch (Throwable $e) {
    fwrite(STDERR, "IMPORT STOPPED: " . $e->getMessage() . "\n");
    exit(1);
}
