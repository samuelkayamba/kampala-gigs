<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\listing;
use App\Models\JobApplication;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiOwnershipTest extends TestCase
{
    use RefreshDatabase;


    public function test_employer_cannot_view_another_employers_application()
    {
        $ownerA = User::factory()->create([
            'role' => 'employer',
        ]);

        $ownerB = User::factory()->create([
            'role' => 'employer',
        ]);

        $applicant = User::factory()->create([
            'role' => 'job_seeker',
        ]);

        $listingB = listing::factory()->create([
            'user_id' => $ownerB->id,
            'status' => 'approved',
        ]);

        $application = JobApplication::create([
            'user_id' => $applicant->id,
            'listing_id' => $listingB->id,
            'cover_letter' => str_repeat('I am interested in this opportunity. ', 2),
            'status' => 'pending',
        ]);

        Sanctum::actingAs($ownerA);

        $this->getJson(
            '/api/employer/applications/' . $application->id
        )->assertNotFound();
    }


     public function test_employer_cannot_change_another_employers_application()
    {
        $ownerA = User::factory()->create([
            'role' => 'employer',
        ]);

        $ownerB = User::factory()->create([
            'role' => 'employer',
        ]);

        $applicant = User::factory()->create([
            'role' => 'job_seeker',
        ]);

        $listingB = listing::factory()->create([
            'user_id' => $ownerB->id,
            'status' => 'approved',
        ]);

        $application = JobApplication::create([
            'user_id' => $applicant->id,
            'listing_id' => $listingB->id,
            'cover_letter' => str_repeat('I am interested in this opportunity. ', 2),
            'status' => 'pending',
        ]);

        Sanctum::actingAs($ownerA);

        $response = $this->patchJson(
            '/api/employer/applications/' . $application->id . '/status',
            [
                'status' => 'accepted',
            ]
            );

        $response->assertNotFound();

         $this->assertDatabaseHas('job_applications', [
            'id' => $application->id,
            'status' => 'pending',
        ]);
    }


        public function test_job_seeker_cannot_view_another_users_application()
    {
         $applicantA = User::factory()->create([
            'role' => 'job_seeker',
        ]);
        $applicantB = User::factory()->create([
            'role' => 'job_seeker',
        ]);

        $owner = User::factory()->create([
            'role' => 'employer',
        ]);

        $listing = listing::factory()->create([
            'user_id' => $owner->id,
            'status' => 'approved',
        ]);

        $application = JobApplication::create([
            'user_id' => $applicantB->id,
            'listing_id' => $listing->id,
            'cover_letter' => str_repeat('I am interested in this opportunity. ', 2),
            'status' => 'pending',
        ]);

        Sanctum::actingAs($applicantA);

         $response=$this->getJson(
            '/api/applications/' . $application->id
         );
         $response->assertNotFound();
    }
}
