<?php

namespace Tests\Feature;

use App\Models\listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListingModerationTest extends TestCase
{
    use RefreshDatabase;
    public function test_employer_creates_listing_with_pending_status()
    {
        //  create an employer account.
        $employer = User::factory()->create([
            'role' => 'employer',
        ]);

        // the employer submits a new listing.
        $response = $this->actingAs($employer)->post('/List', [
            'company' => 'Kampala Tech Ltd',
            'title' => 'Junior Laravel Developer',
            'location' => 'Kampala',
            'email' => 'jobs@kampalatech.ug',
            'website' => 'https://kampalatech.ug',
            'tags' => 'laravel, php',
            'description' => 'We are looking for a Laravel developer.',
            'district' => 'Wakiso',
            'job_type' => 'Full-time',
            'salary_ugx' => 1000000,
            'whatsapp_number' => '+256700123456',
        ]);

        // the listing was saved as pending.
        $response->assertRedirect('/');

        $this->assertDatabaseHas('listings', [
            'title' => 'Junior Laravel Developer',
            'user_id' => $employer->id,
            'status' => 'pending',
        ]);
    }
    public function test_employer_cannot_publish_listing_by_submitting_approved_status()
{
    $employer = User::factory()->create([
        'role' => 'employer',
    ]);

    $this->actingAs($employer)->post('/List', [
        'company' => 'Kampala Tech Ltd',
        'title' => 'Backend Developer',
        'location' => 'Kampala',
        'email' => 'jobs@kampalatech.ug',
        'website' => 'https://kampalatech.ug',
        'tags' => 'laravel, php',
        'description' => 'We need a backend developer.',
        'district' => 'Wakiso',
        'job_type' => 'Full-time',
        'salary_ugx' => 1500000,
        'whatsapp_number' => '+256700123456',
        'status' => 'approved',
    ]);

    $this->assertDatabaseHas('listings', [
        'title' => 'Backend Developer',
        'user_id' => $employer->id,
        'status' => 'pending',
    ]);
}
public function test_pending_listings_are_not_visible_on_homepage()
{
    $pendingListing = \App\Models\listing::factory()->create([
        'title' => 'Pending Laravel Developer',
        'status' => 'pending',
    ]);

    $response = $this->get('/');

    $response->assertDontSee($pendingListing->title);
}
public function test_rejected_listings_are_not_visible_on_homepage(){
    $rejectedListing = listing::factory()->create([
        'title' => 'rejectedTitle',
        'status' => 'rejected'
    ]);
    $response = $this->get('/');
    $response->assertDontSee($rejectedListing->title);
}
public function test_approved_listings_are_visible_on_homepage(){
    $approvedListing = \App\Models\listing::factory()->create([
        'title' => 'Approved Laravel Developer',
        'status' => 'approved',
    ]);
    $response = $this->get('/');
    $response->assertSee($approvedListing->title);
}
public function test_an_admin_can_approve_a_listing(){
    $administrator = User::factory()->create([
        'name'=>'mustafa',
        'role' => 'admin'
    ]);
    $pendinglist = listing::factory()->create([
         'title' => 'pendingTitle',
        'status' => 'pending'
    ]);
    $this->actingAs($administrator);
   $response = $this->patch(route('admin.listings.approve',$pendinglist->id));
    $checkDb = $this->assertDatabaseHas('listings',[
        'id' => $pendinglist->id,
        'status' => 'approved',
    ]);
}
public function test_an_admin_can_reject_a_listing(){
    $administrator = User::factory()->create([
        'name'=>'mustafa',
        'role' => 'admin'
    ]);
    $pendinglist = listing::factory()->create([
         'title' => 'pendingTitle',
        'status' => 'pending'
    ]);
    $this->actingAs($administrator);
   $response = $this->patch(route('admin.listings.reject',$pendinglist->id));
    $checkDb = $this->assertDatabaseHas('listings',[
        'id' => $pendinglist->id,
        'status' => 'rejected',
    ]);
}
public function test_a_non_admin_can_not_approve_a_listing(){
    $employer = User::factory()->create([
        'name'=>'mustafa',
        'role' => 'employer'
    ]);
    $pendinglist = listing::factory()->create([
         'title' => 'pendingTitle',
        'status' => 'pending'
    ]);
    $this->actingAs($employer);
   $response = $this->patch(route('admin.listings.approve',$pendinglist->id));
    $checkDb = $this->assertDatabaseMissing('listings',[
        'id' => $pendinglist->id,
        'status' => 'approve',
    ]);
}
}