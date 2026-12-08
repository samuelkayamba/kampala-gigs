<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\listing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class EmployerApplicationStatusTest extends TestCase
{
    use RefreshDatabase;
    public function test_an_employer_can_update_an_application_status()
{
    // Arrange: create an employer
    $employer = User::factory()->create([
        'role' => 'employer',
    ]);

    // Create a job seeker
    $jobSeeker = User::factory()->create([
        'role' => 'job_seeker',
    ]);

    // Create a listing owned by this employer
    $listing = listing::factory()->create([
        'user_id' => $employer->id,
        'status' => 'approved',
    ]);

    // Create the job seeker's application
    $application = $jobSeeker->jobApplications()->create([
        'listing_id' => $listing->id,
        'status' => 'pending',
        'cover_letter' => 'I have relevant experience and would like to apply.',
    ]);
    //  employer updates the application status
$response = $this->actingAs($employer)->patch(
    route('employer.applications.updateStatus', $application->id),
    [
        'status' => 'accepted',
    ]
);
// Assert: request redirects successfully
$response->assertRedirect();

// Confirm the database saved the new status
$this->assertDatabaseHas('job_applications', [
    'id' => $application->id,
    'status' => 'accepted',
]);
}
public function test_an_employer_cannot_update_another_employers_application_status()
{
    // Arrange: create two employers
    $employerA = User::factory()->create([
        'role' => 'employer',
    ]);

    $employerB = User::factory()->create([
        'role' => 'employer',
    ]);

    // Create a job seeker
    $jobSeeker = User::factory()->create([
        'role' => 'job_seeker',
    ]);

    // Create a listing owned by Employer B
    $listing = listing::factory()->create([
        'user_id' => $employerB->id,
        'status' => 'approved',
    ]);

    // Create an application for Employer B's listing
    $application = $jobSeeker->jobApplications()->create([
        'listing_id' => $listing->id,
        'status' => 'pending',
        'cover_letter' => 'I have relevant experience and would like to apply.',
    ]);

    // Act: Employer A attempts to accept the application
    $response = $this->actingAs($employerA)->patch(
        route('employer.applications.updateStatus', $application->id),
        [
            'status' => 'accepted',
        ]
    );

    // Assert: access is denied
    $response->assertForbidden();

    // Confirm the application remains pending
    $this->assertDatabaseHas('job_applications', [
        'id' => $application->id,
        'status' => 'pending',
    ]);
}
}