<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class AdministrativeUnit extends Model implements Auditable
{
    use AuditableTrait, SoftDeletes;

    protected $fillable = [
        'country_id', 'level_id', 'parent_id',
        'name', 'name_local', 'code', 'pcode',
        'centroid_lat', 'centroid_lng', 'area_km2', 'population',
        'population_year', 'is_active', 'metadata',
    ];

    protected $casts = [
        'is_active'     => 'boolean',
        'metadata'      => 'array',
        'centroid_lat'  => 'float',
        'centroid_lng'  => 'float',
        'area_km2'      => 'integer',
        'population'    => 'integer',
        'population_year' => 'integer',
    ];

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(AdministrativeLevel::class, 'level_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(AdministrativeUnit::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(AdministrativeUnit::class, 'parent_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
