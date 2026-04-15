<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GeoserverStore extends Model
{
    protected $table = 'geoserver_stores';

    protected $fillable = [
        'workspace_id', 'name', 'type', 'connection_string', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(GeoserverWorkspace::class, 'workspace_id');
    }
}
