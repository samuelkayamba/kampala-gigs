<?php

namespace Tests\Feature;

use App\Models\listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class RegistrationRoleTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_example()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
    public function test_employer_registration(){
        $validregistration = [
        'name' => 'samuel',
		'email' => 'sam@gmail.com',
		'password' => 'samuelsamuel',
		'password_confirmation' => 'samuelsamuel',
        'role' => 'employer',
        ];
        $response = $this->post('/users',$validregistration);
        $response -> assertRedirect();
        $this->assertDatabaseHas('users',[
            'name' => 'samuel',
		    'email' => 'sam@gmail.com',
        ]);
    }
    public function test_admin_registration_is_rejected(){
        $adminregistration = [
        'name' => 'admin',
		'email' => 'admin@gmail.com',
		'password' => 'adminadmin',
		'password_confirmation' => 'adminadmin',
        'role' => 'admin',
        ];
        $response = $this->post('/users',$adminregistration);
        $response -> assertRedirect();
        $this->assertDatabaseMissing('users',[
            'name' => 'admin',
		    'email' => 'admin@gmail.com',
            'role'  => 'admin',
        ]);}
    public function test_missing_role_is_rejected(){
        $missingrole = [
        'name' => 'missingrole',
		'email' => 'missingrole@gmail.com',
		'password' => 'missingrole',
		'password_confirmation' => 'missingrole',
        ];
        $response = $this->post('/users',$missingrole);
        $response -> assertRedirect();
        $this->assertDatabaseMissing('users',[
            'name' => 'missingrole',
		    'email' => 'missingrole@gmail.com',
        ]);}
    public function test_jobseeker_registration(){
        $jobseekerdata = [
        'name' => 'jobseeker',
		'email' => 'jobseeker@gmail.com',
		'password' => 'jobseeker',
		'password_confirmation' => 'jobseeker',
        'role' => 'job_seeker'
        ];
        $response = $this->post('/users',$jobseekerdata);
        $response -> assertRedirect();
        $this->assertDatabaseHas('users', [
    'name' => 'jobseeker',
    'email' => 'jobseeker@gmail.com',
    'role' => 'job_seeker',
]);
    }
}