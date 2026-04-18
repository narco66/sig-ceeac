<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LayerCategory extends Model
{
    protected $fillable = [
        'domain_id', 'parent_id', 'code', 'name', 'name_en',
        'description', 'icon', 'sort_order', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer'];

    public function domain(): BelongsTo
    {
        return $this->belongsTo(ThematicDomain::class, 'domain_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(LayerCategory::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(LayerCategory::class, 'parent_id');
    }

    public function layers(): HasMany
    {
        return $this->hasMany(SigLayer::class, 'category_id');
    }

    public function datasets(): HasMany
    {
        return $this->hasMany(Dataset::class, 'category_id');
    }
}
