<?php

namespace Gcorpllc\Messto\Models;

use Illuminate\Database\Eloquent\Model;

class MesstoGateway extends Model
{
    protected $table = 'messto_gateways';

    protected $fillable = [
        'name',
        'driver',
        'settings',
        'is_active',
        'is_default',
    ];

    protected $casts = [
        'settings' => 'array',
        'is_active' => 'boolean',
        'is_default' => 'boolean',
    ];
}
