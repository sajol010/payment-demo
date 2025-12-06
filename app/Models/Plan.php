<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'name',
        'amount',
        'currency',
        'interval',
        'stripe_price_id',
        'active',
    ];

    protected $casts = [
        'active' => 'bool',
    ];
}
