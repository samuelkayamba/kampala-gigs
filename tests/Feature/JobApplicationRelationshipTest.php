<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\JobApplication;
use App\Models\listing;
use App\Models\User;
use Illuminate\Foundation\Testing\WithFaker;
use PharIo\Manifest\Application;
use Tests\TestCase;

class JobApplicationRelationshipTest extends TestCase
{
    use RefreshDatabase;
     public function test_that_an_application_can_retrieve_the_user_and_listing_to_which_it_belongs(){
        $jobSeeker = User::factory()->create([
            'role' => 'job_seeker',
        ]);
        $employer = User::factory()->create([
            'role' => 'employer',
        ]);
        $listing = listing::factory()->create([
            'id' => $employer->id,
            'status' => 'approved',
        ]);
        $application = JobApplication::create([
            'user_id' => $jobSeeker->id,
            'listing_id' => $listing->id,
            'cover_letter' => 'i am interested in this position.',
        ]);
        $this->assertTrue($application->user->is($jobSeeker));
        $this->assertTrue($application->listing->is($listing));
     }
     public function test_user_can_retrieve_their_applications_and_a_listing_can_retrieve_its_applicants(){
        $jobSeeker = User::factory()->create([
            'role' => 'job_seeker',
        ]);

        $employer = User::factory()->create([
            'role' => 'employer',
        ]);

        $listing = listing::factory()->create([
            'user_id' => $employer->id,
            'status' => 'approved',
        ]);

        $application = JobApplication::create([
            'user_id' => $jobSeeker->id,
            'listing_id' => $listing->id,
            'cover_letter' => 'I would like to apply.',
        ]);

        $this->assertTrue(
            $jobSeeker->jobApplications->contains($application)
        );

        $this->assertTrue(
            $listing->applications->contains($application)
        );
     }
     /** This Test has failed to aaert that pending is the status of a created jobApplication*/
     public function test_new_application_defaults_to_pending()
    {
        $jobSeeker = User::factory()->create([
            'role' => 'job_seeker',
        ]);

        $employer = User::factory()->create([
            'role' => 'employer',
        ]);

        $listing = listing::factory()->create([
            'user_id' => $employer->id,
            'status' => 'approved',
        ]);

        $application = JobApplication::create([
            'user_id' => $jobSeeker->id,
            'listing_id' => $listing->id,
            'cover_letter' => 'I am applying for this job.',
        ]);
        $application->refresh();
        $this->assertEquals('pending',$application->status);
    }
}