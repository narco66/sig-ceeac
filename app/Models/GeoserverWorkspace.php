<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GeoserverWorkspace extends Model
{
    protected $table = 'geoserver_workspaces';

    protected $fillable = [
        'name', 'namespace_uri', 'description', 'is_default', 'is_active', 'last_sync_at',
    ];

    protected $casts = [
        'is_default'   => 'boolean',
        'is_active'    => 'boolean',
        'last_sync_at' => 'datetime',
    ];

    public function stores(): HasMany
    {
        return $this->hasMany(GeoserverStore::class, 'workspace_id');
    }

    public function ogcServices(): HasMany
    {
        return $this->hasMany(OgcService::class, 'workspace_id');
    }
}
