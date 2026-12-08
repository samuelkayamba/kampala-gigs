<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJobApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table ->foreignId('user_id')
                   ->constrained('users','id')
                   ->onDelete('cascade');
            $table ->foreignId('listing_id')
                   ->constrained('listings','id')
                   ->onDelete('cascade');
            $table ->text('cover_letter');
            $table->string('status')->default('pending');
            $table ->timestamps();
            $table ->unique(['user_id','listing_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('job_applications');
    }
}
