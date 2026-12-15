
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AddMissingUserForeignKeyToListingsTable extends Migration
{
    /**
     * Rebuild the listings table with or without its user foreign key.
     */
    private function rebuildListingsTable($withForeignKey)
    {
        // Remember the current SQLite foreign-key setting.
        $foreignKeysEnabled = (int) DB::selectOne(
            'PRAGMA foreign_keys'
        )->foreign_keys;

        // SQLite only allows this setting to change outside a transaction.
        DB::statement('PRAGMA foreign_keys = OFF');

        try {
            DB::beginTransaction();

            DB::statement('
                CREATE TABLE listings_new (
                    id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                    title VARCHAR NOT NULL,
                    tags VARCHAR NOT NULL,
                    company VARCHAR NOT NULL,
                    location VARCHAR NOT NULL,
                    email VARCHAR NOT NULL,
                    logo VARCHAR,
                    website VARCHAR NOT NULL,
                    description TEXT NOT NULL,
                    created_at DATETIME,
                    updated_at DATETIME,
                    user_id INTEGER,
                    district VARCHAR,
                    job_type VARCHAR,
                    salary_ugx INTEGER,
                    whatsapp_number VARCHAR,
                    status VARCHAR NOT NULL DEFAULT \'pending\'
                    ' . ($withForeignKey
                        ? ', CONSTRAINT listings_user_id_foreign
                           FOREIGN KEY (user_id)
                           REFERENCES users (id)
                           ON DELETE CASCADE'
                        : '') . '
                )
            ');

            DB::statement('
                INSERT INTO listings_new (
                    id,
                    title,
                    tags,
                    company,
                    location,
                    email,
                    logo,
                    website,
                    description,
                    created_at,
                    updated_at,
                    user_id,
                    district,
                    job_type,
                    salary_ugx,
                    whatsapp_number,
                    status
                )
                SELECT
                    id,
                    title,
                    tags,
                    company,
                    location,
                    email,
                    logo,
                    website,
                    description,
                    created_at,
                    updated_at,
                    user_id,
                    district,
                    job_type,
                    salary_ugx,
                    whatsapp_number,
                    status
                FROM listings
            ');

            DB::statement('DROP TABLE listings');

            DB::statement(
                'ALTER TABLE listings_new RENAME TO listings'
            );

            // Validate all existing foreign-key relationships before committing.
            $violations = DB::select('PRAGMA foreign_key_check');

            if (!empty($violations)) {
                throw new RuntimeException(
                    'Foreign-key violations detected while rebuilding listings.'
                );
            }

            DB::commit();
        } catch (\Throwable $exception) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            throw $exception;
        } finally {
            // Restore the original connection setting.
            DB::statement(
                'PRAGMA foreign_keys = ' . ($foreignKeysEnabled ? 'ON' : 'OFF')
            );
        }
    }

           public function up()
    {
        if (DB::getDriverName() === 'pgsql') {
            return;
        }

        $this->rebuildListingsTable(true);
    }

    public function down()
    {
        if (DB::getDriverName() === 'pgsql') {
            return;
        }

        $this->rebuildListingsTable(false);
    }
}
