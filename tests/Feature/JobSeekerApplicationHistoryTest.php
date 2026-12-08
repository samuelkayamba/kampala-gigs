<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\listing;
use App\Models\JobApplication;

class JobSeekerApplicationHistoryTest extends TestCase
{
    use RefreshDatabase;
    public function test_a_job_seeker_sees_only_their_applications()
{
    //  create a job seeker A
    $jobSeekerA = User::factory()->create([
        'role' => 'job_seeker',
    ]);
    //  create a job seeker B
    $jobSeekerB = User::factory()->create([
        'role' => 'job_seeker',
    ]);
    // create listing
    $listingA = listing::factory()->create([
        'title' => 'Plumber',
        'status' => 'approved',
    ]);
    // create listing
    $listingB = listing::factory()->create([
        'title' => 'Electrician',
        'status' => 'approved',
    ]);
    $responseA = $this->actingAs($jobSeekerA)->post(
    route('applications.store', $listingA->id),
    [
        'cover_letter' => 'I am interested in this plumbing opportunity and have relevant experience.',
    ]
);

    $responseB = $this->actingAs($jobSeekerB)->post(
    route('applications.store', $listingB->id),
    [
        'cover_letter' => 'I am interested in this Electrician opportunity and have relevant experience.',
    ]
);
$responseA->assertRedirect('/');
$responseB->assertRedirect('/');

    $responseA2 = $this->actingAs($jobSeekerA)->get(
    route('applications.index', $listingB->id)
);
    $responseA2->assertOk();
    $responseA2->assertSee('Plumber');
$responseA2->assertDontSee('Electrician');
}

public function test_application_history_displays_correct_listing_details()
{
    //  create a job seeker
    $jobSeeker = User::factory()->create([
        'role' => 'job_seeker',
    ]);

    // create listing
    $listing = listing::factory()->create([
        'title' => 'Senior Plumber',
        'company' => 'Kampala Plumbing Ltd',
        'status' => 'approved',
    ]);
    // Creating an application belonging to the job seeker
   $jobSeeker->jobApplications()->create([
    'listing_id' => $listing->id,
    'status' => 'pending',
    'cover_letter' => 'I have experience in plumbing and
                        would like to apply for this opportunity.',
]);

    $response = $this->actingAs($jobSeeker)->get(
    route('applications.index', $listing->id)
);

    $response->assertOk();

$response->assertSee('Senior Plumber');
$response->assertSee('Kampala Plumbing Ltd');
$response->assertSee('Pending');
}
public function test_a_job_seeker_with_no_applications_sees_the_empty_state()
{
    // Create a job seeker
    $jobSeeker = User::factory()->create([
        'role' => 'job_seeker',
    ]);

    // Visit application history
    $response = $this->actingAs($jobSeeker)->get(
        route('applications.index')
    );

    // Assert page loads
    $response->assertOk();

    // Assert empty-state message appears
    $response->assertSee("You've Not Applied Anywhere Yet!", false);

    // Assert first-application link appears
    $response->assertSee('Make Your First Application...');
}
}