<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoordinateReferenceSystem extends Model
{
    protected $table = 'coordinate_reference_systems';

    protected $fillable = [
        'srid', 'code', 'name', 'description', 'type',
        'datum', 'unit', 'area_of_use', 'is_default', 'is_active',
    ];

    protected $casts = [
        'srid'       => 'integer',
        'is_default' => 'boolean',
        'is_active'  => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
