<?php

namespace App\Models;

use App\Models\listing;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
                'name',
                'email',
                'password',
                'role'

    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    //JobApplication relationship
    public function jobApplications()
    {
        return $this->hasMany(JobApplication::class);
    }
    // A user can have many listings
public function listings()
{
    return $this->hasMany(listing::class, 'user_id');
}
public function isAdmin(){
    return $this->role === 'admin';
}
public function isEmployer(){
    return $this->role === 'employer';
}
public function isJobSeeker(){
    return $this->role === 'job_seeker';
}

public function payments(){
    return $this->hasMany(Payment::class);
}
}