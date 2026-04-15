<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class Country extends Model implements Auditable
{
    use HasFactory, AuditableTrait, SoftDeletes;

    protected $fillable = [
        'name', 'name_en', 'name_pt', 'iso2', 'iso3',
        'phone_code', 'capital', 'currency_code', 'currency_name',
        'official_language', 'area_km2', 'population',
        'is_member', 'is_active', 'flag_path',
        'centroid_lat', 'centroid_lng', 'metadata',
    ];

    protected $casts = [
        'is_member'  => 'boolean',
        'is_active'  => 'boolean',
        'metadata'   => 'array',
        'area_km2'   => 'integer',
        'population' => 'integer',
        'centroid_lat' => 'float',
        'centroid_lng' => 'float',
    ];

    // ── Relationships ────────────────────────────────────────

    public function administrativeUnits(): HasMany
    {
        return $this->hasMany(AdministrativeUnit::class);
    }

    public function administrativeLevels(): HasMany
    {
        return $this->hasMany(AdministrativeLevel::class);
    }

    public function organisations(): HasMany
    {
        return $this->hasMany(Organisation::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    // ── Scopes ───────────────────────────────────────────────

    public function scopeMembers($query)
    {
        return $query->where('is_member', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // ── Accessors ────────────────────────────────────────────

    public function getFlagUrlAttribute(): ?string
    {
        return $this->flag_path
            ? asset('storage/' . $this->flag_path)
            : "https://flagcdn.com/48x36/{$this->iso2_lower}.png";
    }

    public function getIso2LowerAttribute(): string
    {
        return strtolower($this->iso2);
    }
}
