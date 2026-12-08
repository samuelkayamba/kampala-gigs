<?php

namespace App\Http\Controllers;

use App\Models\listing;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //Getting all pending listings
    public function index(){
        $listings = listing::where('status','pending')
        ->latest()
        ->paginate(10);
    //Counting listings by status
    $pendingCount=listing::where('status','pending')->count();
    $approvedCount=listing::where('status','approved')->count();
    $rejectedCount=listing::where('status','rejected')->count();
        return view('admin.index',compact(
            'listings',
            'pendingCount',
            'approvedCount',
            'rejectedCount'
        ));
    }
    public function approve(listing $listing){
        $listing->status = 'approved';
        $listing->save();
        return redirect()
                ->back()
                ->with('successMessage','Listing approved successfuly.');
    }
    public function reject(listing $listing){
        $listing->status = 'rejected';
        $listing->save();
        return redirect()
                ->back()
                ->with('successMessage','Listing rejected successfully');
    }
}
