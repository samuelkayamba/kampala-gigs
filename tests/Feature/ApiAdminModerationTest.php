<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\listing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiAdminModerationTest extends TestCase
{
    use RefreshDatabase;


 public function test_admin_can_approve_pending_listing()
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $listing = listing::factory()->create([
            'status' => 'pending',
        ]);

        Sanctum::actingAs($admin);

        $this->patchJson(
            '/api/admin/listings/' . $listing->id . '/approve'
        )->assertOk();

        $this->assertDatabaseHas('listings', [
            'id' => $listing->id,
            'status' => 'approved',
        ]);
    }


        public function test_admin_can_reject_pending_listing()
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $listing = listing::factory()->create([
            'status' => 'pending',
        ]);

        Sanctum::actingAs($admin);

        $this->patchJson(
            '/api/admin/listings/' . $listing->id . '/reject'
        )->assertOk();

        $this->assertDatabaseHas('listings', [
            'id' => $listing->id,
            'status' => 'rejected',
        ]);
    }


    public function test_employer_cannot_approve_listing()
    {

       $employer = User::factory()->create([
            'role' => 'employer',
        ]);

        $listing = listing::factory()->create([
            'status' => 'pending',
        ]);

        Sanctum::actingAs($employer);

        $response = $this->patchJson(
            '/api/admin/listings/' . $listing->id . '/approve'
        );

        $response->assertForbidden();

        $this->assertDatabaseHas('listings', [
            'id' => $listing->id,
            'status' => 'pending',
        ]);
    }


        public function test_admin_cannot_approve_already_rejected_listing()
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $listing = listing::factory()->create([
            'status' => 'rejected',
        ]);

        Sanctum::actingAs($admin);

        $response = $this->patchJson(
            '/api/admin/listings/' . $listing->id . '/approve'
        );

        $response->assertNotFound();

        $this->assertDatabaseHas('listings', [
            'id' => $listing->id,
            'status' => 'rejected',
        ]);
    }
}
