<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\EmployerApplicationController;
use App\Http\Controllers\JobApplicationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ListingsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PaymentController;

//Main Page
Route::get('/', [ListingsController::class, 'index'])
    ->name('listings.index');
//Showing a single List
Route::get('/List/{Listing}', [ListingsController::class, 'show'])
    ->where('Listing', '[0-9]+');


//admin only dashboard route with middleware
Route::middleware(['auth','role:admin'])->group(function(){
Route::get('/admin/listings',[AdminController::class,'index'])->name('admin.listings.index');
Route::patch('/admin/listings/{listing}/approve',[AdminController::class,'approve'])->name('admin.listings.approve');
Route::patch('/admin/listings/{listing}/reject',[AdminController::class,'reject'])->name('admin.listings.reject');
});


//employer only application dashboard route with middleware
Route::middleware(['auth','role:employer'])->group(function(){
Route::get('/employer/listings/{listing}/applications',[EmployerApplicationController::class,'index'])->name('employer.applications.index');
Route::get('/employer/applications/{application}',[EmployerApplicationController::class,'show'])->name('employer.applications.show');
Route::patch('/employer/applications/{application}/status',[EmployerApplicationController::class,'updateStatus'])->name('employer.applications.updateStatus');
});


//grouped admin and employer only shared routes with middleware
Route::middleware(['auth','role:employer,admin'])->group(function(){
//show create form
Route::get('/List/create', [ListingsController::class, 'create']);
//Store a list Data
Route::post('/List',[ListingsController::class, 'store']);
//Show Edit form
Route::get('/List/{id}/edit',[ListingsController::class, 'edit']);
//Update List
Route::put('/List/{Listing}', [ListingsController::class, 'update']);
//Delete a List
Route::delete('/List/{Listing}', [ListingsController::class, 'destroy']);
// Manage Listings
Route::get('/listings/manage', [ListingsController::class, 'manage']);
});


//grouped routes with auth & role middleware for those who are only Job_Seekers
Route::middleware(['auth','role:job_seeker'])->group(function(){
    Route::get('/jobs/{listing}/apply',[JobApplicationController::class,'create'])->name('applications.create');
    Route::post('/jobs/{listing}/apply',[JobApplicationController::class,'store'])->name('applications.store');
    Route::get('/my-applications',[JobApplicationController::class,'index'])->name('applications.index');
});


//grouped routes with auth & role middleware for admin,jobseeker,employer.
Route::post('/logout', [UserController::class, 'logout'])
    ->middleware('auth');


//grouped routes with guest middleware for those who are only guests
Route::middleware(['guest'])->group(function(){
    //Show Registration Form
Route::get('/register',[UserController::class, 'register']);
//Registering a New User
Route::post('/users',[UserController::class, 'store']);
// Display the login form
Route::get('/login', [UserController::class, 'showLogin'])->name('login');
// Process login credentials
Route::post('/user/authenticate', [UserController::class, 'login']);
});


// payment routes
Route::post('/payments/{payment}/verify', [
    PaymentController::class,
    'verify'
])->middleware('auth')->name('payments.verify');
Route::get('/payments/{payment}/pending', [
    PaymentController::class,
    'pending'
])->middleware('auth')->name('payments.pending');
Route::get('/listings/{listingId}/feature/checkout', [
    PaymentController::class,
    'checkout'
])->middleware(['auth','role:employer'])->name('payments.checkout');
Route::post('/listings/{listingId}/feature', [
    PaymentController::class,
    'initiate'
])->middleware(['auth','role:employer'])->name('payments.initiate');
Route::get('/listings/feature/history', [
    PaymentController::class,
    'history'
])->middleware('auth')->name('payments.history');
Route::get('/listings/{listingId}/feature/success', [
    PaymentController::class,
    'success'
])->middleware('auth')->name('payments.success');
Route::get('/listings/{listingId}/feature/failed', [
    PaymentController::class,
    'failed'
])->middleware('auth')->name('payments.failed');
