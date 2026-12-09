
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPerformanceIndexesToListingsAndJobApplications extends Migration
{
    /**
     * Add indexes to improve frequently used queries.
     */
    public function up()
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->index(
                ['status', 'created_at'],
                'listings_status_created_at_index'
            );

            $table->index(
                ['user_id', 'created_at'],
                'listings_user_id_created_at_index'
            );
        });

        Schema::table('job_applications', function (Blueprint $table) {
            $table->index(
                ['listing_id', 'created_at'],
                'job_applications_listing_id_created_at_index'
            );

            $table->index(
                ['user_id', 'created_at'],
                'job_applications_user_id_created_at_index'
            );
        });
    }

    /**
     * Remove the indexes when rolling back.
     */
    public function down()
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropIndex('listings_status_created_at_index');
            $table->dropIndex('listings_user_id_created_at_index');
        });

        Schema::table('job_applications', function (Blueprint $table) {
            $table->dropIndex('job_applications_listing_id_created_at_index');
            $table->dropIndex('job_applications_user_id_created_at_index');
        });
    }
}