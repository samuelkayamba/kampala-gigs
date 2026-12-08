<?php

namespace App\Http\Controllers;

use App\Models\listing;
use App\Models\JobApplication;
use Illuminate\Http\Request;

class EmployerApplicationController extends Controller
{
    private function ensureListingOwner(listing $listing){
        if((int) $listing->user_id !== (int) auth()->id()){
            abort(403);
        }
    }
    private function ensureApplicationOwner(JobApplication $application){
        if((int) $application->listing->user_id !== (int) auth()->id()){
            abort(403);
        }
    }
    public function index(listing $listing){
        $this->ensureListingOwner($listing);
        $applications = $listing->applications()
                                   ->with('user')
                                   ->latest()
                                   ->paginate(10);
        return view('employer.applications.index',compact('listing','applications'));
    }
    public function show(JobApplication $application){
        $this->ensureApplicationOwner($application);
        $application->load(['user', 'listing']);
        return view('employer.applications.show',compact('application'));
    }
    public function updateStatus(Request $request, JobApplication $application){
        $this->ensureApplicationOwner($application);
        $validated = $request->validate([
            'status' => 'required|in:pending,shortlisted,accepted,rejected',
        ]);
        $application->update([
            'status' => $validated['status'],
        ]);
        return redirect()
               ->back()
               ->with('successMessage','Application status updated successfully.');
    }
}