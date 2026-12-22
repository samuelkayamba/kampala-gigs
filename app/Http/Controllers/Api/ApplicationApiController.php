<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\JobApplicationResource;
use App\Models\JobApplication;
use App\Models\listing;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class ApplicationApiController extends Controller
{
    public function index(Request $request)
    {
        $applications = $request->user()
            ->jobApplications()
            ->with('listing')
            ->latest()
            ->paginate(10);

        return JobApplicationResource::collection($applications);
    }


public function store(Request $request)
{
    $validated = $request->validate([
        'listing_id' => 'required|integer|exists:listings,id',
        'cover_letter' => 'required|string|min:30|max:5000',
    ]);

    $listing = listing::where('status', 'approved')
        ->findOrFail($validated['listing_id']);

    try {

        $application = $request->user()
            ->jobApplications()
            ->create([
                'listing_id' => $listing->id,
                'cover_letter' => $validated['cover_letter'],
                'status' => 'pending',
            ]);

    } catch (QueryException $exception) {

        // The database unique constraint is the final
        // protection against simultaneous duplicate requests.

        $duplicateExists = $request->user()
            ->jobApplications()
            ->where('listing_id', $listing->id)
            ->exists();

        if ($duplicateExists) {
            return response()->json([
                'message' => 'You have already applied for this listing.',
            ], 409);
        }

        // Do not hide unrelated database failures.
        throw $exception;
    }

    $application->load('listing');

    return response()->json([
        'message' => 'Application submitted successfully.',
        'data' => new JobApplicationResource($application),
    ], 201);
}

    public function show(Request $request, $id)
    {
        $application = $request->user()
            ->jobApplications()
            ->with('listing')
            ->findOrFail($id);

        return new JobApplicationResource($application);
    }
}