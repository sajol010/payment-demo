<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'gateway',
        'subscription_id',
        'customer_id',
        'customer_email',
        'status',
        'checkout_type',
        'amount',
        'currency',
        'plan_name',
        'start_date',
        'end_date',
        'raw_response',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];
}
