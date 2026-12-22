<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\JobApplicationResource;
use App\Models\JobApplication;
use Illuminate\Http\Request;

class EmployerApplicationApiController extends Controller
{
    public function index(Request $request)
    {
        $applications = JobApplication::whereHas(
            'listing',
            function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            }
        )
        ->with(['listing', 'user'])
        ->latest()
        ->paginate(10);

        return response()->json([
            'data' => $applications->getCollection()->map(
                function ($application) {
                    return [
                        'id' => $application->id,
                        'status' => $application->status,
                        'cover_letter' => $application->cover_letter,
                        'applicant' => [
                            'id' => $application->user->id,
                            'name' => $application->user->name,
                            'email' => $application->user->email,
                        ],
                        'listing' => [
                            'id' => $application->listing->id,
                            'title' => $application->listing->title,
                            'company' => $application->listing->company,
                        ],
                    ];
                }
            ),
            'current_page' => $applications->currentPage(),
            'last_page' => $applications->lastPage(),
            'per_page' => $applications->perPage(),
            'total' => $applications->total(),
        ]);
    }

    public function show(Request $request, $id)
    {
        $application = JobApplication::whereHas(
            'listing',
            function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            }
        )
        ->with(['listing', 'user'])
        ->findOrFail($id);

        return response()->json([
            'data' => [
                'id' => $application->id,
                'status' => $application->status,
                'cover_letter' => $application->cover_letter,
                'applicant' => [
                    'id' => $application->user->id,
                    'name' => $application->user->name,
                    'email' => $application->user->email,
                ],
                'listing' => [
                    'id' => $application->listing->id,
                    'title' => $application->listing->title,
                    'company' => $application->listing->company,
                ],
            ],
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,shortlisted,accepted,rejected',
        ]);

        $application = JobApplication::whereHas(
            'listing',
            function ($query) use ($request) {
                $query->where('user_id', $request->user()->id);
            }
        )->findOrFail($id);

        $application->update([
            'status' => $validated['status'],
        ]);

        return response()->json([
            'message' => 'Application status updated successfully.',
            'data' => [
                'id' => $application->id,
                'status' => $application->status,
            ],
        ]);
    }
}