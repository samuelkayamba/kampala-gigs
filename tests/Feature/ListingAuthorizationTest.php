<?php

namespace Tests\Feature;

use App\Models\listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class ListingAuthorizationTest extends TestCase
{
    use RefreshDatabase;
 public function test_jobseeker_can_not_create_listing()
{
    $jobseeker = User::factory()->create([
        'name' => 'jobseeker',
        'email' => 'jobseeker@gmail.com',
        'role' => 'job_seeker',
    ]);

    $response = $this->actingAs($jobseeker)
                     ->get('/List/create');

    $response->assertStatus(403);
}
public function test_employer_can_not_access_admin_dashboard(){
    $employerDbData = User::factory()->create([
         'name' => 'employer',
        'email' => 'employer@gmail.com',
        'role' => 'employer',
    ]);
    $response = $this->actingAs($employerDbData)
                     ->get('/admin/listings');
    $response->assertStatus(403);
}
public function test_jobseeker_can_not_access_admin_dashboard(){
    $jobseekerDbData = User::factory()->create([
         'name' => 'jobseeker',
        'email' => 'jobseeker@gmail.com',
        'role' => 'job_seeker',
    ]);
    $response = $this->actingAs($jobseekerDbData)
                     ->get('/admin/listings');
    $response->assertStatus(403);
}
public function test_that_employer_can_not_manage_another_employers_listing(){
    $employerA = User::factory()->create([
         'name' => 'employerA',
        'email' => 'employerA@gmail.com',
        'role' => 'employer',
    ]);
    $employerB = User::factory()->create([
         'name' => 'employerB',
        'email' => 'employerB@gmail.com',
        'role' => 'employer',
    ]);
    $employerAlisting = listing::factory()->create([
        'user_id'  => $employerA->id,
        'district' => 'Wakiso',
        'job_type' => 'Short Gig',
    ]);
    $response = $this->actingAs($employerB)
                     ->get('/List/' . $employerAlisting->id . '/edit');
    $response -> assertStatus(403);
}
public function test_employer_can_not_update_another_employers_listing(){
    $employerA = User::factory()->create([
         'name' => 'employerA',
        'email' => 'employerA@gmail.com',
        'role' => 'employer',
    ]);
    $employerB = User::factory()->create([
         'name' => 'employerB',
        'email' => 'employerB@gmail.com',
        'role' => 'employer',
    ]);
    $employerAlisting =listing::factory()->create([
        'user_id'  => $employerA->id,
        'district' => 'Wakiso',
        'job_type' => 'Short Gig',
    ]);
    $response = $this->actingAs($employerB)
                     ->put('/List/' . $employerAlisting->id,[
                        'title' => 'Hacked listing title',
                     ]);
    $this->assertDatabaseMissing('listings',[
                     'id' => $employerAlisting->id,
                     'title' => 'Hacked listing title',
]);
}
public function test_employer_can_not_delete_another_employers_listing(){
    $employerA = User::factory()->create([
         'name' => 'employerA',
        'email' => 'employerA@gmail.com',
        'role' => 'employer',
    ]);
    $employerB = User::factory()->create([
         'name' => 'employerB',
        'email' => 'employerB@gmail.com',
        'role' => 'employer',
    ]);
    $employerAlisting =listing::factory()->create([
        'user_id'  => $employerA->id,
        'district' => 'Wakiso',
        'job_type' => 'Short Gig',
    ]);
    $response = $this->actingAs($employerB)
                     ->delete('/List/' . $employerAlisting->id,
                     );
    $this->assertDatabaseHas('listings',[
                     'id' => $employerAlisting->id,
                     'district' => 'Wakiso',
]);
}
public function test_that_employer_can_manage_their_own_listings(){
    $employer = User::factory()->create([
         'name' => 'employerA',
        'email' => 'employerA@gmail.com',
        'role' => 'employer',
    ]);
    $employerlisting =listing::factory()->create([
        'user_id'  => $employer->id,
        'district' => 'Wakiso',
        'job_type' => 'Short Gig',
    ]);
    $response = $this->actingAs($employer)
                     ->get('/listings/manage');
    $response->assertStatus(200);
}
}