<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ThematicDomain extends Model
{
    protected $fillable = [
        'parent_id', 'code', 'name', 'name_en', 'description',
        'color_hex', 'icon', 'sort_order', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer'];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ThematicDomain::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(ThematicDomain::class, 'parent_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
