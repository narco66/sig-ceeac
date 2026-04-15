<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SensitivityLevel extends Model
{
    protected $fillable = [
        'code', 'name', 'description', 'color_hex', 'access_level', 'requires_approval',
    ];

    protected $casts = [
        'access_level'     => 'integer',
        'requires_approval' => 'boolean',
    ];
}
