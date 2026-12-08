<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'listing_id',
        'cover_letter',
        'status',
    ];
     // The application belongs to one job seeker
    public function user(){
        return $this->belongsTo(User::class);
    }
    // The application belongs to one job listing
    public function listing(){
        return $this->belongsTo(listing::class);
    }
}
