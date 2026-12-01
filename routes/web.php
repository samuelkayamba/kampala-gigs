<?php

use App\Http\Controllers\AdminController;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ListingsController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//Main Page
Route::get('/', [ListingsController::class, 'index']);
//Showing a single List
Route::get('/List/{Listing}', [ListingsController::class, 'show'])
    ->where('Listing', '[0-9]+');
//admin only dashboard route with middleware
Route::middleware(['auth','role:admin'])->group(function(){
Route::get('/admin/listings',[AdminController::class,'index'])->name('admin.listings.index');
Route::patch('/admin/listings/{listing}/approve',[AdminController::class,'approve'])->name('admin.listings.approve');
Route::patch('/admin/listings/{listing}/reject',[AdminController::class,'reject'])->name('admin.listings.reject');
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
// User Logging Out
Route::post('/logout',[UserController::class, 'logout']);
});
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