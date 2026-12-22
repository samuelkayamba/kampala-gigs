<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\listing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiApplicationTest extends TestCase
{
    use RefreshDatabase;


    public function test_job_seeker_can_apply_to_approved_listing()
    {
        $job_seeker = User::factory()->create([
            'role' => 'job_seeker',
        ]);

        $listing = listing::factory()->create([
            'status' => 'approved',
        ]);

        Sanctum::actingAs($job_seeker);

        $response = $this->postJson('/api/applications', [
            'listing_id' => $listing->id,
            'cover_letter' => str_repeat(
                'I am interested in this opportunity. ',
                2
            ),
        ]);

           $response->assertCreated();

           $this->assertDatabaseHas('job_applications', [
            'user_id' => $job_seeker->id,
            'listing_id' => $listing->id,
            'status' => 'pending',
        ]);
    }


     public function test_job_seeker_cannot_apply_to_pending_listing()
    {
        $job_seeker = User::factory()->create([
            'role' => 'job_seeker',
        ]);

        $listing = listing::factory()->create([
            'status' => 'pending',
        ]);

        Sanctum::actingAs($job_seeker);

        $response = $this->postJson('/api/applications', [
            'listing_id' => $listing->id,
            'cover_letter' => str_repeat(
                'I am interested in this opportunity. ',
                2
            ),
        ]);

           $response->assertNotFound();
    }


    public function test_job_seeker_cannot_apply_twice()
    {
        $job_seeker = User::factory()->create([
            'role' => 'job_seeker',
        ]);

        $listing = listing::factory()->create([
            'status' => 'approved',
        ]);

        Sanctum::actingAs($job_seeker);

        $response1 = $this->postJson('/api/applications', [
            'listing_id' => $listing->id,
            'cover_letter' => str_repeat(
                'I am interested in this opportunity. ',
                2
            ),
        ]);

        $response2 = $this->postJson('/api/applications', [
            'listing_id' => $listing->id,
            'cover_letter' => str_repeat(
                'I am interested in this opportunity. ',
                2
            ),
        ]);

           $response1->assertCreated();

           $response2->assertStatus(409);

           $this->assertDatabaseCount('job_applications',1);
    }

     public function test_cover_letter_must_meet_minimum_length()
    {

         $job_seeker = User::factory()->create([
            'role' => 'job_seeker',
        ]);

        $listing = listing::factory()->create([
            'status' => 'approved',
        ]);

        Sanctum::actingAs($job_seeker);

        $response = $this->postJson('/api/applications', [
            'listing_id' => $listing->id,
            'cover_letter' => 'ShortCoverLetter. ',
        ]);

        $response->assertUnprocessable();
    }


    public function test_application_history_only_returns_current_users_applications()
    {

         $userA = User::factory()->create([
            'role' => 'job_seeker',
        ]);

        $userB = User::factory()->create([
            'role' => 'job_seeker',
        ]);

        $listing = listing::factory()->create([
            'status' => 'approved',
        ]);

        $userA->jobApplications()->create([
            'listing_id' => $listing->id,
            'cover_letter' => str_repeat('My application letter. ', 3),
            'status' => 'pending',
        ]);

        $userB->jobApplications()->create([
            'listing_id' => $listing->id,
            'cover_letter' => str_repeat('Another application letter. ', 3),
            'status' => 'pending',
        ]);



        Sanctum::actingAs($userA);

        $response = $this->getJson('/api/applications');

        $response->assertOk();

        $this->assertCount(
            1,
            $response->json('data')
        );
    }
}
