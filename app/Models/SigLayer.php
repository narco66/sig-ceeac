<?php

namespace App\Models;

use App\Traits\HasWorkflow;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class SigLayer extends Model implements Auditable
{
    use HasFactory, AuditableTrait, SoftDeletes, HasWorkflow;

    protected $table = 'sig_layers';

    protected $fillable = [
        'category_id', 'owner_id', 'organisation_id', 'crs_id', 'sensitivity_level_id',
        'code', 'name', 'name_en', 'abstract',
        'geometry_type', 'source_type', 'srid', 'status',
        'geoserver_workspace', 'geoserver_store', 'geoserver_layer', 'default_style', 'on_geoserver',
        'is_public', 'is_queryable', 'is_downloadable',
        'min_scale', 'max_scale',
        'bbox_min_x', 'bbox_min_y', 'bbox_max_x', 'bbox_max_y',
        'data_date', 'last_update_date', 'feature_count', 'file_size_bytes',
        'view_count', 'download_count',
        'source_url', 'file_path', 'file_original_name', 'file_mime_type',
        'attributes_schema', 'style_config', 'metadata',
        'validation_notes', 'validated_by', 'validated_at',
    ];

    protected $casts = [
        'is_public'         => 'boolean',
        'is_queryable'      => 'boolean',
        'is_downloadable'   => 'boolean',
        'on_geoserver'      => 'boolean',
        'attributes_schema' => 'array',
        'style_config'      => 'array',
        'metadata'          => 'array',
        'data_date'         => 'date',
        'last_update_date'  => 'date',
        'validated_at'      => 'datetime',
        'feature_count'     => 'integer',
        'file_size_bytes'   => 'integer',
        'view_count'        => 'integer',
        'download_count'    => 'integer',
        'srid'              => 'integer',
    ];

    // ── Relationships ────────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(LayerCategory::class, 'category_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function organisation(): BelongsTo
    {
        return $this->belongsTo(Organisation::class);
    }

    public function crs(): BelongsTo
    {
        return $this->belongsTo(CoordinateReferenceSystem::class, 'crs_id');
    }

    public function sensitivityLevel(): BelongsTo
    {
        return $this->belongsTo(SensitivityLevel::class, 'sensitivity_level_id');
    }

    public function validatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function countries(): BelongsToMany
    {
        return $this->belongsToMany(Country::class, 'layer_country');
    }

    public function ogcServices()
    {
        return $this->hasMany(OgcService::class, 'sig_layer_id');
    }

    // ── Scopes ───────────────────────────────────────────────

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    // ── Accessors ────────────────────────────────────────────

    public function getWmsUrlAttribute(): ?string
    {
        if (! $this->geoserver_layer) return null;
        $ws = $this->geoserver_workspace ?? config('sig.geoserver.workspace');
        $base = config('sig.geoserver.url');
        return "{$base}/{$ws}/wms";
    }

    public function getFullLayerNameAttribute(): string
    {
        $ws = $this->geoserver_workspace ?? config('sig.geoserver.workspace');
        return "{$ws}:{$this->geoserver_layer}";
    }

    public function getFileSizeHumanAttribute(): ?string
    {
        if (! $this->file_size_bytes) return null;
        $units = ['o', 'Ko', 'Mo', 'Go'];
        $i = 0;
        $size = $this->file_size_bytes;
        while ($size >= 1024 && $i < count($units) - 1) {
            $size /= 1024;
            $i++;
        }
        return round($size, 1) . ' ' . $units[$i];
    }

    public function hasFile(): bool
    {
        return $this->file_path && \Illuminate\Support\Facades\Storage::disk('local')->exists($this->file_path);
    }
}
