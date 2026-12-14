<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'listing_id',
    'reference',
    'provider',
    'provider_reference',
    'provider_customer_id',
    'provider_payment_method_id',
    'payment_instruction',
    'amount',
    'currency',
    'status',
    'paid_at',
    'payment_method',
    'mobile_number',
];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function listing()
    {
        return $this->belongsTo(listing::class);
    }
}
