<?php

namespace Tests\Feature;

use App\Models\listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListingApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_api_returns_only_approved_listings()
    {
        $employer = User::factory()->create([
            'role' => 'employer',
        ]);

        listing::factory()->create([
            'user_id' => $employer->id,
            'status' => 'approved',
        ]);

        listing::factory()->create([
            'user_id' => $employer->id,
            'status' => 'pending',
        ]);

        $response = $this->getJson('/api/listings');

        $response->assertOk();
        $response->assertJsonCount(1, 'data');
    }

    public function test_public_api_does_not_show_pending_listing()
    {
        $employer = User::factory()->create([
            'role' => 'employer',
        ]);

        $listing = listing::factory()->create([
            'user_id' => $employer->id,
            'status' => 'pending',
        ]);

        $response = $this->getJson(
            '/api/listings/' . $listing->id
        );

        $response->assertStatus(404);
    }

    public function test_public_api_returns_an_approved_listing()
    {
        $employer = User::factory()->create([
            'role' => 'employer',
        ]);

        $listing = listing::factory()->create([
            'user_id' => $employer->id,
            'status' => 'approved',
        ]);

        $response = $this->getJson(
            '/api/listings/' . $listing->id
        );

        $response->assertOk();
        $response->assertJsonPath(
            'data.id',
            $listing->id
        );
    }
}
