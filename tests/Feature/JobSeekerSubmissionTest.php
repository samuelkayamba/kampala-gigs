<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\JobApplication;
use App\Models\listing;
use App\Models\User;
use Tests\TestCase;

class JobSeekerSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_authenticated_job_seeker_can_apply_for_an_approved_listing()
    {
        // Create a job seeker
    $jobSeeker = User::factory()->create([
        'role' => 'job_seeker',
    ]);

    // Create an approved job listing
    $listing = listing::factory()->create([
        'status' => 'approved',
    ]);

    // Making the jobseeker authenticated
    $response = $this->actingAs($jobSeeker)->post(
        route('applications.store', $listing->id),
        [
            'cover_letter' => 'i am interested in this opportunity,I have relevant experience and the skills required for this position.',
        ]
        );
          // verify that the user is really redirected to '/' after applying for a
        $response->assertRedirect('/');
         // verify the application was saved
        $this->assertDatabaseHas('job_applications',[
            'user_id' => $jobSeeker->id,
            'listing_id' => $listing->id,
            'status' => 'pending',

        ]);
    }
    public function test_a_job_seeker_cannot_apply_twice_for_the_same_listing(){
        $jobSeeker = User::factory()->create([
            'role' => 'job_seeker'
        ]);
        $listing = listing::factory()->create([
            'status' => 'approved'
        ]);
       $response = $this->actingAs($jobSeeker)
                       ->post(route('applications.store',$listing->id),
                       [
        'cover_letter' => 'i need this gig and i qualify with over twenty years of experience in this industry and as per now,am applying'
                       ]);
       $response2 = $this->actingAs($jobSeeker)
                       ->post(route('applications.store',$listing->id),
                       [
        'cover_letter' => 'this is my second submission to the same listing and i dont think my application will be accepted because the application should allow that insecurity'
                       ]);
        // The second attempt should be rejected
        $response2->assertForbidden();
        // Only one application should exist
        $this->assertDatabaseCount('job_applications', 1);
    }
    public function test_a_job_seeker_cannot_apply_for_a_pending_listing()
{
    //  create a job seeker
    $jobSeeker = User::factory()->create([
        'role' => 'job_seeker',
    ]);

    // create a pending listing
    $listing = listing::factory()->create([
        'status' => 'pending',
    ]);

    $response = $this->actingAs($jobSeeker)->post(route('applications.store',$listing->id),[
                'cover_letter' => 'this is my  submission to the pending list and i dont think this application
                will be accepted because the application should allow that insecurity'
    ]);
    $response->assertForbidden();
    $this->assertDatabaseCount('job_applications',0);
}
public function test_a_guest_cannot_apply_for_a_listing()
{
    // create a pending listing
    $listing = listing::factory()->create([
        'status' => 'approved',
    ]);
$response = $this->post(route('applications.store',$listing->id),[
                'cover_letter' => 'this is my  submission as a guest and i dont think this application
                will be accepted because the application should allow that insecurity'
    ]);
    $response->assertRedirect('login');
    $this->assertDatabaseCount('job_applications',0);
}
public function test_an_employer_cannot_apply_for_a_listing()
{
    //  create an employer
    $employer = User::factory()->create([
        'role' => 'employer',
    ]);

    // create an approved listing
    $listing = listing::factory()->create([
        'status' => 'approved',
    ]);
    $response = $this->actingAs($employer)->post(route('applications.store',$listing->id),[
                'cover_letter' => 'a employer and this is my  submission to the list and i dont think this application
                will be accepted because the application should allow that insecurity'
    ]);
    $response->assertForbidden();
    $this->assertDatabaseCount('job_applications',0);
}
public function test_a_job_seeker_can_view_their_applications()
{
    //  create a job seeker
    $jobSeeker = User::factory()->create([
        'role' => 'job_seeker',
    ]);

    // create approved listing
    $listing = listing::factory()->create([
        'title' => 'Plumber',
        'status' => 'approved',
    ]);
    // creating an application belonging to this jobseeker
    $jobSeeker -> jobApplications()->create([
        'listing_id' => $listing -> id,
        'status' => 'pending',
        'cover_letter' => 'a  and this is my  submission to the list and i dont think this application
                will be accepted because the application should allow that insecurity'
    ]);

    $response = $this->actingAs($jobSeeker)->get(route('applications.index'));
    $response->assertOk();
    $response->assertSee($listing->title);
}
public function test_a_job_seeker_cannot_submit_a_short_cover_letter()
{
     //  create a job seeker
    $jobSeeker = User::factory()->create([
        'role' => 'job_seeker',
    ]);

    // create approved listing
    $listing = listing::factory()->create([
        'title' => 'Plumber',
        'status' => 'approved',
    ]);

    $response = $this->actingAs($jobSeeker)->post(route('applications.store',$listing->id),[
        'cover_letter' => 'my  submission..'
    ]);
   $response->assertSessionHasErrors('cover_letter');
   $this->assertDatabaseCount('job_applications',0);
}
public function test_a_job_seeker_cannot_submit_an_empty_cover_letter()
{
    $jobSeeker = User::factory()->create([
        'role' => 'job_seeker',
    ]);

    // create approved listing
    $listing = listing::factory()->create([
        'title' => 'Plumber',
        'status' => 'approved',
    ]);

    $response = $this->actingAs($jobSeeker)->post(route('applications.store',$listing->id),[
        'cover_letter' => ''
    ]);
   $response->assertSessionHasErrors('cover_letter');
   $this->assertDatabaseCount('job_applications',0);
}
}