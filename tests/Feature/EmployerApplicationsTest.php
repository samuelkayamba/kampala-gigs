<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\listing;
use App\Models\JobApplication;

class EmployerApplicationsTest extends TestCase
{
    use RefreshDatabase;
    public function test_an_employer_can_view_applications_for_their_listing()
{
    //  create a employer
    $employer = User::factory()->create([
        'role' => 'employer',
    ]);
    //  create jobseeker
    $jobSeeker = User::factory()->create([
        'role' => 'job_seeker',
    ]);
    // create listing
    $listing = listing::factory()->create([
        'user_id' => $employer->id,
        'status' => 'approved',
    ]);
    $jobSeeker->jobApplications()->create([
    'listing_id' => $listing->id,
    'status' => 'pending',
    'cover_letter' => 'I have relevant experience and would like to apply.',
]);

$response = $this->actingAs($employer)->get(
    route('employer.applications.index', $listing->id)
);
$response->assertOk();
$response->assertSee($jobSeeker->name);
$response->assertSee($listing->title);
}
public function test_an_employer_cannot_view_applications_for_another_employers_listing()
{
    $employerA = User::factory()->create([
        'role' => 'employer',
    ]);

    $employerB = User::factory()->create([
        'role' => 'employer',
    ]);

    $jobSeeker = User::factory()->create([
        'role' => 'job_seeker',
    ]);

    $listing = listing::factory()->create([
        'user_id' => $employerB->id,
        'status' => 'approved',
    ]);

    $jobSeeker->jobApplications()->create([
        'listing_id' => $listing->id,
        'status' => 'pending',
        'cover_letter' => 'I have relevant experience and would like to apply.',
    ]);

    $response = $this->actingAs($employerA)->get(
    route('employer.applications.index', $listing->id)
);
$response->assertForbidden();
}
public function test_an_employer_can_view_application_details_for_their_listing()
{
    $employer = User::factory()->create([
        'role' => 'employer',
    ]);

    $jobSeeker = User::factory()->create([
        'role' => 'job_seeker',
    ]);

    $listing = listing::factory()->create([
        'user_id' => $employer->id,
        'status' => 'approved',
    ]);

    $application = $jobSeeker->jobApplications()->create([
        'listing_id' => $listing->id,
        'status' => 'pending',
        'cover_letter' => 'I have relevant experience and would like to apply.',
    ]);

    $response = $this->actingAs($employer)->get(
        route('employer.applications.show', $application->id)
    );

    $response->assertOk();
    $response->assertSee($jobSeeker->name);
    $response->assertSee($listing->title);
    $response->assertSee('I have relevant experience and would like to apply.');
}

public function test_an_employer_cannot_view_application_details_for_another_employers_listing()
{
    $employerA = User::factory()->create([
        'role' => 'employer',
    ]);

    $employerB = User::factory()->create([
        'role' => 'employer',
    ]);

    $jobSeeker = User::factory()->create([
        'role' => 'job_seeker',
    ]);

    $listing = listing::factory()->create([
        'user_id' => $employerB->id,
        'status' => 'approved',
    ]);

    $application = $jobSeeker->jobApplications()->create([
        'listing_id' => $listing->id,
        'status' => 'pending',
        'cover_letter' => 'I have relevant experience and would like to apply.',
    ]);

    $response = $this->actingAs($employerA)->get(
        route('employer.applications.show', $application->id)
    );

    $response->assertForbidden();
}
public function test_an_employer_can_update_the_status_of_an_application_for_their_listing()
{
    $employer = User::factory()->create([
        'role' => 'employer',
    ]);

    $jobSeeker = User::factory()->create([
        'role' => 'job_seeker',
    ]);

    $listing = listing::factory()->create([
        'user_id' => $employer->id,
        'status' => 'approved',
    ]);

    $application = $jobSeeker->jobApplications()->create([
        'listing_id' => $listing->id,
        'status' => 'pending',
        'cover_letter' => 'I have relevant experience and would like to apply.',
    ]);

    $response = $this->actingAs($employer)->patch(
        route('employer.applications.updateStatus', $application->id),
        ['status' => 'shortlisted']
    );

    $response->assertRedirect();

    $this->assertDatabaseHas('job_applications', [
        'id' => $application->id,
        'status' => 'shortlisted',
    ]);
}
}