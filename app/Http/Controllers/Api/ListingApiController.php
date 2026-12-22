<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\listing;
use App\Http\Resources\ListingResource;
use Illuminate\Http\Request;

class ListingApiController extends Controller
{
    public function index(Request $request)
    {
        $listings = listing::query()
            ->where('status', 'approved')
            ->filter($request->only([
                'search',
                'tag',
                'district',
                'job_type'
            ]))
            ->orderByRaw(
                    'CASE WHEN featured_until > CURRENT_TIMESTAMP THEN 1 ELSE 0 END DESC'
                )
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return ListingResource::collection($listings);
    }

    public function show($id)
    {
        $listing = listing::where('status', 'approved')
            ->findOrFail($id);

        return new ListingResource($listing);
    }
}
