<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class UserController extends Controller
{
    //Show Registration Form
    public function register(){
        return view('users.register');
    }

    //Store a User
    public function store(Request $request){
       $formFields = $request->validate([
    'role' => 'required|in:employer,job_seeker',
    'name' => ['required', 'string', 'min:3', 'max:255'],
    'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
    'password' => [
    'required',
    'confirmed',
    Password::min(8),
],
]);
    //Hashing Password
        $formFields['password'] = bcrypt($formFields['password']);
    //creating New User
    $user=User::create($formFields);

    //Logging In
    auth()->login($user);
    //After login, regenerate the session
    $request->session()->regenerate();
        return Redirect('/')->with('successMessage','User Created and Logged In');
    }

    //User Log Out
    public function logout(Request $request){
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('successMessage',"You've LoggedOut");



    }

    // Display login form
public function showLogin()
{
    return view('users.login');
}
  //  logging in

public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    // Create a unique key using the email and IP address.
    $key = Str::lower($request->input('email')) . '|' . $request->ip();

    // Check whether the maximum attempts have been reached.
    if (RateLimiter::tooManyAttempts($key, 5)) {
        $seconds = RateLimiter::availableIn($key);

        return back()->withErrors([
            'email' => "Too many login attempts. Please try again in {$seconds} seconds.",
        ])->onlyInput('email');
    }

    // Attempt authentication.
    if (auth()->attempt($credentials)) {
        // Clear failed attempts after successful login.
        RateLimiter::clear($key);

        // Regenerate session ID.
        $request->session()->regenerate();

        return Redirect('/')->with('successMessage', "Welcome Back");
    }

    // Record a failed login attempt.
    RateLimiter::hit($key, 60);

    return back()->withErrors([
        'email' => 'Wrong credentials',
    ])->onlyInput('email');
}
}
