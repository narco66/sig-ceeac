<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AdministrativeLevel extends Model
{
    protected $fillable = ['country_id', 'level', 'name', 'name_local', 'description'];

    protected $casts = ['level' => 'integer'];

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function administrativeUnits(): HasMany
    {
        return $this->hasMany(AdministrativeUnit::class, 'level_id');
    }
}
