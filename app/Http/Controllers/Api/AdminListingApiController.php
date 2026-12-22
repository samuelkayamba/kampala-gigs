<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ListingResource;
use App\Models\listing;

class AdminListingApiController extends Controller
{
    public function pending()
    {
        $listings = listing::where('status', 'pending')
            ->latest()
            ->paginate(10);

        return ListingResource::collection($listings);
    }

    public function approve($id)
    {
        $listing = listing::where('status', 'pending')
            ->findOrFail($id);

        $listing->update([
            'status' => 'approved',
        ]);

        return response()->json([
            'message' => 'Listing approved successfully.',
            'data' => new ListingResource($listing),
        ]);
    }

    public function reject($id)
    {
        $listing = listing::where('status', 'pending')
            ->findOrFail($id);

        $listing->update([
            'status' => 'rejected',
        ]);

        return response()->json([
            'message' => 'Listing rejected successfully.',
            'data' => new ListingResource($listing),
        ]);
    }
}