<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiRoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;


    public function test_job_seeker_cannot_access_employer_applications()
    {
        $job_seeker = User::factory()->create(['role' => 'job_seeker']);
        Sanctum::actingAs($job_seeker);
        $response = $this->getJson('/api/employer/applications');

        $response->assertForbidden();
    }


     public function test_employer_cannot_access_admin_pending_listings()
    {
        $employer = User::factory()->create(['role' => 'employer']);
        Sanctum::actingAs($employer);
        $response =  $this->getJson('/api/admin/listings/pending');

        $response  ->assertForbidden();
    }


     public function test_job_seeker_cannot_access_admin_pending_listings()
    {
         $job_seeker = User::factory()->create(['role' => 'job_seeker']);
        Sanctum::actingAs($job_seeker);
        $response = $this->getJson('/api/admin/listings/pending');

        $response->assertForbidden();
    }


        public function test_admin_can_access_pending_listings()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin);
        $response = $this->getJson('/api/admin/listings/pending');

        $response->assertOk();
    }


       public function test_guest_cannot_access_admin_pending_listings()
    {
        $response = $this->getJson('/api/admin/listings/pending');

        $response->assertUnauthorized();
    }



    public function test_expired_token_cannot_access_api_user()
{
    // Set token expiration to 1 minute for this test.
    config(['sanctum.expiration' => 1]);

    $user = User::factory()->create();

    // Issue a token.
    $token = $user->createToken('test-token')->plainTextToken;

    // Retrieve the stored token record.
    $accessToken = $user->tokens()->latest()->first();

    // Make the token older than the configured expiry.
    $accessToken->forceFill([
        'created_at' => now()->subMinutes(2),
    ])->save();

    // Attempt to access the protected endpoint.
    $this->withToken($token)
        ->getJson('/api/user')
        ->assertUnauthorized();
}


public function test_fresh_token_can_access_api_user()
{
    config(['sanctum.expiration' => 1]);

    $user = User::factory()->create();

    $token = $user->createToken('fresh-token')->plainTextToken;

    $this->withToken($token)
        ->getJson('/api/user')
        ->assertOk()
        ->assertJson([
            'data' => [
                'id' => $user->id,
                'email' => $user->email,
                'role' => 'job_seeker',
            ],
        ]);
}
}
