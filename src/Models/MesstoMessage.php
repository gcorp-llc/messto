<?php

namespace Gcorpllc\Messto\Models;

use Illuminate\Database\Eloquent\Model;

class MesstoMessage extends Model
{
    protected $table = 'messto_messages';

    protected $fillable = [
        'recipient',
        'content',
        'driver',
        'status',
        'tracking_code',
        'response',
        'sent_at',
    ];

    protected $casts = [
        'response' => 'array',
        'sent_at' => 'datetime',
    ];
}
