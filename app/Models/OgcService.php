<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OgcService extends Model
{
    protected $table = 'ogc_services';

    protected $fillable = [
        'sig_layer_id', 'workspace_id', 'service_type',
        'service_url', 'layer_name', 'style_name',
        'is_active', 'published_at', 'last_sync_at', 'capabilities',
    ];

    protected $casts = [
        'is_active'    => 'boolean',
        'published_at' => 'datetime',
        'last_sync_at' => 'datetime',
        'capabilities' => 'array',
    ];

    public function layer(): BelongsTo
    {
        return $this->belongsTo(SigLayer::class, 'sig_layer_id');
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(GeoserverWorkspace::class, 'workspace_id');
    }
}
