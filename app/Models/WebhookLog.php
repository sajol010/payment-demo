<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebhookLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'gateway',
        'event_type',
        'event_id',
        'payload',
        'received_at',
        'delivery_status',
        'replayed_at',
        'last_response_code',
    ];

    protected $casts = [
        'received_at' => 'datetime',
        'replayed_at' => 'datetime',
    ];
}
