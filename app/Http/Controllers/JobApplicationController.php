<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\listing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobApplicationController extends Controller
{
    // Display the application form
public function create(listing $listing)
{
    // Only approved listings can receive applications
    if ($listing->status !== 'approved') {
        abort(404);
    }

    return view('applications.create', [
        'Listing' => $listing
    ]);
}


   public function store(Request $request, listing $listing){
    //  Get the currently authenticated user
    $user = Auth::user();
    // Confirm the applicant is a job seeker
         if ( $user->role !== 'job_seeker' ) {
        abort(403, 'Unauthorised Action');
    }
    // Confirm the listing is approved
     /** @var \App\Models\listing $listing */
        if ( $listing->status !== 'approved' ) {
        abort(403, 'This listing is not available for applications.');
    }
    //  Check whether this user has already applied
     /** @var \App\Models\User $user */
    $alreadyApplied = $user->jobApplications()
        ->where('listing_id', $listing->id)
        ->exists();
        if ($alreadyApplied) {
        abort(403, 'You have already applied for this listing.');
    }
        $formFields = $request->validate([
            'cover_letter' => ['required','string','min:30','max:5000'],
        ]);
       //  Save the application
    JobApplication::create([
        'user_id' => auth()->id(),
        'listing_id' => $listing->id,
        'cover_letter' => $formFields['cover_letter'],
        'status' => 'pending',
    ]);
 //  Redirect with a success message
    return redirect('/')
        ->with('successMessage', 'Your application has been successfully received.');
}
public function index(){
    /** Helping Intelephense's static analysis avoid incorrectly inferring auth()->user(). */
    /** @var \App\Models\User $user */
    $user = auth()->user();
    $applications = $user->jobApplications()
                          ->with('listing')
                          ->latest()
                          ->paginate(10);
 return view('applications.index', compact('applications'));
}
}