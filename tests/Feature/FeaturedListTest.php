<?php

namespace Tests\Feature;

use App\Models\listing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class FeaturedListTest extends TestCase
{
    public function test_listing_is_featured_only_when_expiry_is_in_the_future()
{
//test when the listing's featured_until is ahead
    $listing = new listing();
    $listing->featured_until = now()->addDays(2);
    $this->assertTrue($listing->isFeatured());

 //test when the listing's featured_until is less than the expiry date
    $listing->featured_until = now()->subMinute();
    $this->assertFalse($listing->isFeatured());

 //test when the listing's featured_until is empty
    $listing->featured_until = null;
    $this->assertFalse($listing->isFeatured());
}
}
