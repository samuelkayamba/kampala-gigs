<?php

namespace Tests\Feature;

use App\Models\listing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiPublicListingSecurityTest extends TestCase
{
    use RefreshDatabase;


    public function test_public_api_returns_approved_listings()
    {
        $approved = listing::factory()->create([
            'status' => 'approved',
        ]);

        $pending = listing::factory()->create([
            'status' => 'pending',
        ]);

        $rejected = listing::factory()->create([
            'status' => 'rejected',
        ]);

        $response = $this->getJson('/api/listings');

        $response->assertOk();

        $response->assertJsonFragment([
            'id' => $approved->id,
        ]);

        $response->assertJsonMissing([
            'id' => $pending->id,
        ]);

        $response->assertJsonMissing([
            'id' => $rejected->id,
        ]);
    }


    public function test_public_api_cannot_show_pending_listing_by_id()
    {
        $listing = listing::factory()->create([
            'status' => 'pending',
        ]);

        $this->getJson('/api/listings/' . $listing->id)
            ->assertNotFound();
    }


    public function test_public_api_cannot_show_rejected_listing_by_id()
    {
        $listing = listing::factory()->create([
            'status' => 'rejected',
        ]);

        $this->getJson('/api/listings/' . $listing->id)
            ->assertNotFound();
    }
}
