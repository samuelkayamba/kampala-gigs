<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\listing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiEmployerApplicationTest extends TestCase
{
    use RefreshDatabase;


    public function test_employer_can_update_owned_application_status()
    {
        $employer = User::factory()->create([
            'role' => 'employer',
        ]);

        $applicant = User::factory()->create([
            'role' => 'job_seeker',
        ]);

        $listing = listing::factory()->create([
            'user_id' => $employer->id,
            'status' => 'approved',
        ]);

        $application = $applicant->jobApplications()->create([
            'listing_id' => $listing->id,
            'cover_letter' => str_repeat('I am interested in this job. ', 3),
            'status' => 'pending',
        ]);

        Sanctum::actingAs($employer);

        $response = $this->patchJson(
            '/api/employer/applications/' . $application->id . '/status',
            [
                'status' => 'shortlisted',
            ]
            );
        $response->assertOk();

        $response->assertJsonPath('data.status', 'shortlisted');

        $this->assertDatabaseHas('job_applications', [
            'id' => $application->id,
            'status' => 'shortlisted',
        ]);
    }

      public function test_employer_cannot_submit_invalid_application_status()
    {

        $employer = User::factory()->create([
            'role' => 'employer',
        ]);

        $applicant = User::factory()->create([
            'role' => 'job_seeker',
        ]);

        $listing = listing::factory()->create([
            'user_id' => $employer->id,
            'status' => 'approved',
        ]);

        $application = $applicant->jobApplications()->create([
            'listing_id' => $listing->id,
            'cover_letter' => str_repeat('I am interested in this job. ', 3),
            'status' => 'pending',
        ]);

        Sanctum::actingAs($employer);

        $response = $this->patchJson(
            '/api/employer/applications/' . $application->id . '/status',
            [
                'status' => 'invalid status',
            ]
            );
        $response->assertUnprocessable();

        $this->assertDatabaseHas('job_applications', [
            'id' => $application->id,
            'status' => 'pending',
        ]);
    }
}
