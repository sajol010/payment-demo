<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'name',
        'amount',
        'currency',
        'description',
        'features',
        'active',
    ];

    protected $casts = [
        'features' => 'array',
        'active' => 'bool',
    ];
}
