<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiAuthenticationTest extends TestCase
{
    use RefreshDatabase;

        public function test_registration_creates_a_job_seeker_and_returns_token()
    {
       $response = $this->postJson('/api/register', [
            'name' => 'Test Job Seeker',
            'email' => 'seeker@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'job_seeker',
        ]);

        $response->assertCreated();
        $response->assertJsonPath('user.role','job_seeker');
        $response->assertJsonPath('token_type','Bearer');
        $response->assertJsonStructure([
             'user',
             'token',
             'token_type',
        ]);
        $this->assertDatabaseHas('users',[
            'email' => 'seeker@example.test',
            'role' => 'job_seeker',
        ]);
        $this->assertTrue(Hash::check('Password123!',User::where('email','seeker@example.test')
            ->first()->password
    ));
    }


     public function test_registration_creates_an_employer()
    {
        $response = $this->postJson('/api/register',[
            'name' => 'Test employer',
            'email' => 'employer@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'employer',
        ]);

        $response->assertCreated();
        $response->assertJsonPath('user.role','employer');
    }


      public function test_public_registration_cannot_create_admin()
    {
        $response = $this->postJson('/api/register',[
            'name' => 'Unauthorized Admin',
            'email' => 'admin@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'admin',
        ]);

        $response->assertUnprocessable();
        $this->assertDatabaseMissing('users',[
            'email' => 'admin@example.test',
            'role' => 'admin',
        ]);
    }


        public function test_registration_requires_password_confirmation()
    {
        $response = $this->postJson('/api/register',[
            'name' => 'user',
            'email' => 'user@example.test',
            'password' => 'no passwordconfirmation!',
            'role' => 'employer',
        ]);

        $response->assertUnprocessable();
        $this->assertDatabaseMissing('users',['name' => 'user',
            'email' => 'user@example.test',
            ]);
    }


        public function test_login_returns_token_for_valid_credentials()
    {
        User::factory()->create([
            'email' => 'login@example.test',
            'password' => Hash::make('Password123!'),
            'role' => 'job_seeker',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'login@example.test',
            'password' => 'Password123!',
        ]);

        $response->assertOk();
        $response->assertJsonStructure([
            'user','token','token_type'
        ]);
        $response->assertJsonPath('token_type','Bearer');
    }


        public function test_login_rejects_wrong_password()
    {
         User::factory()->create([
            'email' => 'wrong-password@example.test',
            'password' => Hash::make('CorrectPassword123!'),
            'role' => 'job_seeker',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'wrong-password@example.test',
            'password' => 'wrongPassword!',
        ]);

        $response->assertUnprocessable();
    }


        public function test_guest_cannot_access_protected_user_endpoint()
    {
        $response=$this->getJson('/api/user');

        $response->assertUnauthorized();
    }


     public function test_authenticated_user_can_access_user_endpoint()
    {
        $user = User::factory()->create([
            'role' => 'job_seeker',
        ]);

        Sanctum::actingAs($user);

        $response = $this->getJson('/api/user');

        $response->assertOk();
        $response->assertJsonPath('data.id', $user->id);
        $response->assertJsonPath('data.role', 'job_seeker');
    }


    public function test_logout_revokes_current_personal_access_token()
    {
        $user = User::factory()->create();

        $issued = $user->createToken('test_token');

        $this->withToken($issued->plainTextToken)
             ->postJson('api/logout')
             ->assertok();

        $this->assertDatabaseMissing('personal_access_tokens', [
            'id' => $issued->accessToken->id,
        ]);
    }
}