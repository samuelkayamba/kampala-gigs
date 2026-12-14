<?php

namespace App\Http\Controllers;

use App\Models\listing;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Validated;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Validation\Rule;

class ListingsController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
   // showing all records ordered by newest first
    public function index()
    {
        $files = listing::query()
    ->where('status', 'approved')
    ->filter(request(['tag', 'search', 'district', 'job_type']))
    ->orderByRaw(
        'CASE WHEN featured_until > CURRENT_TIMESTAMP THEN 1 ELSE 0 END DESC'
    )
    ->orderBy('created_at', 'desc')
    ->paginate(6)
    ->withQueryString();
        return view('listings.index', compact('files'));
    }
    //Creating a List
       public function create(){

        return view('listings.create');
       }
       // showing single record/list depending on its id
   public function show(Listing $Listing)
{
    //It avoids revealing that an unpublished listing exists even when someone guesses that URL and visit it directly.its only visible to owner/admin
$user = Auth::user();

if (
    $Listing->status !== 'approved' &&
    $Listing->user_id != Auth::id() &&
    !($user instanceof User && $user->isAdmin())
) {
    abort(404);
}
    return view('listings.show', compact('Listing'));
}
//Store a List
       public function store(Request $request)
{    $formFields = $request->validate([
        'company' => ['required',],
        'title' => 'required',
        'location' => 'required',
        'email' => 'required|email',
        'website' => ['nullable','url',],
        'tags' => 'required',
        'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                    ],
        'description' => 'required',
        'district' => ['required','string',Rule::in(config('gigs.districts')),],
        'job_type' =>['required','string',Rule::in(config('gigs.job_types')),],
        'salary_ugx' => ['nullable','integer','min:0',],
        'whatsapp_number' => ['nullable','regex:/^(?:\+256|0)7[0-9]{8}$/',],
    ]);
    $formFields['website'] = $formFields['website'] ?? '';
    //setting the explicit status
    $formFields['status'] = 'pending';
    //associating the listing with the logged-in employer:
    $formFields['user_id'] = auth()->id();
//storing image
    if ($request->hasFile('logo')) {
        $formFields['logo'] = $request->file('logo')->store('logos', 'public');
    }

    // Save the listing under the currently logged-in user
  /** @var \App\Models\User $user */
$user = Auth::user();
$listing = $user->listings()->create($formFields);

//dd($listing->toArray());
    return redirect('/')->with(
        'successMessage',
        'The Gig is successfully Posted!'
    );
}

// Show Edit form
public function edit(int $id)
{
    $Listing = Listing::findOrFail($id);

    // Only the owner can edit their listing
    if ((int) $Listing->user_id !== (int) auth()->id()) {
        abort(403, 'Unauthorized action.');
    }

    return view('listings.edit', ['Listing' => $Listing]);
}

// Update a listing
public function update(Request $request, Listing $Listing)
{
    // Make sure the logged-in user owns the listing
    if ((int) $Listing->user_id !== (int) auth()->id()) {
        abort(403, 'Unauthorised Action');
    }
    $formFields = $request->validate([
        'company' => ['required'],
        'title' => ['required'],
        'location' => ['required'],
        'email' => ['required', 'email'],
        'website' => ['nullable', 'url',],
        'tags' => ['required'],
        'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                ],
        'description' => ['required'],
        'district' => [
            'required',
            'string',
            Rule::in(config('gigs.districts')),
        ],
        'job_type' => [
            'required',
            'string',
            Rule::in(config('gigs.job_types')),
        ],
        'salary_ugx' => ['nullable', 'integer', 'min:0'],
        'whatsapp_number' => [
            'nullable',
            'regex:/^(?:\+256|0)7[0-9]{8}$/',
        ],
    ]);
    // Store an empty string when no website is provided
$formFields['website'] = $formFields['website'] ?? '';

    // Only replace the logo if a new one was uploaded
    if ($request->hasFile('logo')) {
        $formFields['logo'] = $request->file('logo')->store('logos', 'public');
    }
    //editing an approved listing sends it back for review just after validation and authorization
    $formFields['status'] = 'pending';
    $Listing->update($formFields);

    return redirect('/')
        ->with('successMessage', 'The listing is successfully Updated!');
}


                  //Delete a List
    public function destroy(Listing $Listing)
{
    if($Listing->user_id != auth()->id()){
        abort(403,'Unauthorised Action');
    }
    $Listing->delete();
    return Redirect('/')->with('successMessage','Listing Deleted Successfully');
}

                //Manage Listings
                public function manage()
{
    // Employers only see their own listings
    $listings = listing::where('user_id', auth()->id())
        ->latest()
        ->paginate(10);

    return view('listings.manage', compact('listings'));
}
        }