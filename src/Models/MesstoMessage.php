<?php

namespace Gcorpllc\Messto\Models;

use Illuminate\Database\Eloquent\Model;

class MesstoMessage extends Model
{
    protected $table = 'messto_messages';

    protected $fillable = [
        'recipient',
        'content',
        'pattern_id',
        'driver',
        'provider_used',
        'status',
        'tracking_code',
        'cost',
        'retry_count',
        'response',
        'metadata',
        'sent_at',
    ];

    protected $casts = [
        'response' => 'array',
        'metadata' => 'array',
        'cost' => 'decimal:2',
        'retry_count' => 'integer',
        'sent_at' => 'datetime',
    ];
}
