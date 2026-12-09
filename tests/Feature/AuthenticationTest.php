<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\RateLimiter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_login_with_valid_credentials()
    {
        //  create a user with the factory's default password.
        $user = User::factory()->create([
            'email' => 'samuel@example.com',
            'role' => 'employer',
        ]);

        // submit the login form.
        $response = $this->post('/user/authenticate', [
            'email' => 'samuel@example.com',
            'password' => 'password',
        ]);

        // the user is authenticated and redirected.
        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    public function test_a_user_cannot_login_with_an_incorrect_password()
    {
        User::factory()->create([
            'email' => 'samuel@example.com',
            'role' => 'employer',
        ]);

        $response = $this->post('/user/authenticate', [
            'email' => 'samuel@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_an_authenticated_user_can_logout()
    {
        $user = User::factory()->create([
            'role' => 'employer',
        ]);

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/');
        $this->assertGuest();
    }

public function test_login_is_blocked_after_five_failed_attempts()
{
    User::factory()->create([
        'email' => 'samuel@example.com',
        'role' => 'employer',
    ]);

    // Submit five incorrect passwords.
    for ($attempt = 1; $attempt <= 5; $attempt++) {
        $response = $this->post('/user/authenticate', [
            'email' => 'samuel@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
    }

    // The sixth attempt should be blocked by the rate limiter.
    $response = $this->post('/user/authenticate', [
        'email' => 'samuel@example.com',
        'password' => 'password',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
}

public function test_successful_login_clears_failed_attempts()
{
    $user = User::factory()->create([
        'email' => 'samuel@example.com',
        'role' => 'employer',
    ]);

    $key = 'samuel@example.com|127.0.0.1';

    // Record four failed attempts.
    for ($attempt = 1; $attempt <= 4; $attempt++) {
        $this->post('/user/authenticate', [
            'email' => 'samuel@example.com',
            'password' => 'wrong-password',
        ]);
    }

    // Confirm the failed attempts were recorded.
    $this->assertEquals(4, RateLimiter::attempts($key));

    // Log in successfully.
    $response = $this->post('/user/authenticate', [
        'email' => 'samuel@example.com',
        'password' => 'password',
    ]);

    $response->assertRedirect('/');
    $this->assertAuthenticatedAs($user);

    // Confirm the failed-attempt counter was cleared.
    $this->assertEquals(0, \Illuminate\Support\Facades\RateLimiter::attempts($key));
}
public function test_login_is_allowed_after_lockout_expires()
{
    $user = User::factory()->create([
        'email' => 'samuel@example.com',
        'role' => 'employer',
    ]);

    // Record five failed login attempts.
    for ($attempt = 1; $attempt <= 5; $attempt++) {
        $this->post('/user/authenticate', [
            'email' => 'samuel@example.com',
            'password' => 'wrong-password',
        ]);
    }

    // Confirm the account is temporarily blocked.
    $response = $this->post('/user/authenticate', [
        'email' => 'samuel@example.com',
        'password' => 'password',
    ]);

    $response->assertSessionHasErrors('email');

    // Move the test clock forward beyond the 60-second lockout.
    $this->travel(61)->seconds();

    // A valid login should now succeed.
    $response = $this->post('/user/authenticate', [
        'email' => 'samuel@example.com',
        'password' => 'password',
    ]);

    $response->assertRedirect('/');
    $this->assertAuthenticatedAs($user);
}
public function test_failed_attempts_for_one_email_do_not_block_another_email()
{
    User::factory()->create([
        'email' => 'samuel@example.com',
        'role' => 'employer',
    ]);

    $otherUser = User::factory()->create([
        'email' => 'other@example.com',
        'role' => 'employer',
    ]);

    // Record five failed attempts for the first email.
    for ($attempt = 1; $attempt <= 5; $attempt++) {
        $this->post('/user/authenticate', [
            'email' => 'samuel@example.com',
            'password' => 'wrong-password',
        ]);
    }

    // The second email should still be able to log in.
    $response = $this->post('/user/authenticate', [
        'email' => 'other@example.com',
        'password' => 'password',
    ]);

    $response->assertRedirect('/');
    $this->assertAuthenticatedAs($otherUser);
}
}
