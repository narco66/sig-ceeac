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

class Dataset extends Model implements Auditable
{
    use HasFactory, AuditableTrait, SoftDeletes, HasWorkflow;

    protected $fillable = [
        'owner_id', 'organisation_id', 'category_id', 'sensitivity_level_id',
        'code', 'title', 'description', 'format', 'status', 'access_type',
        'keywords', 'lineage', 'data_quality',
        'file_path', 'file_original_name', 'file_mime_type', 'file_size_bytes', 'file_hash',
        'data_start_date', 'data_end_date', 'publication_date',
        'source_organisation', 'license', 'language',
        'spatial_resolution_m', 'bbox_min_x', 'bbox_min_y', 'bbox_max_x', 'bbox_max_y',
        'version', 'parent_version_id',
        'download_count', 'view_count', 'feature_count',
        'validation_notes', 'validated_by', 'validated_at',
        'metadata_iso', 'metadata',
    ];

    protected $casts = [
        'data_start_date'  => 'date',
        'data_end_date'    => 'date',
        'publication_date' => 'date',
        'validated_at'     => 'datetime',
        'keywords'         => 'array',
        'metadata_iso'     => 'array',
        'metadata'         => 'array',
        'file_size_bytes'  => 'integer',
        'feature_count'    => 'integer',
        'version'          => 'integer',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function organisation(): BelongsTo
    {
        return $this->belongsTo(Organisation::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(LayerCategory::class, 'category_id');
    }

    public function sensitivityLevel(): BelongsTo
    {
        return $this->belongsTo(SensitivityLevel::class, 'sensitivity_level_id');
    }

    public function countries(): BelongsToMany
    {
        return $this->belongsToMany(Country::class, 'dataset_country');
    }

    public function layers(): BelongsToMany
    {
        return $this->belongsToMany(SigLayer::class, 'dataset_layer');
    }

    public function parentVersion(): BelongsTo
    {
        return $this->belongsTo(Dataset::class, 'parent_version_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function getFileSizeHumanAttribute(): ?string
    {
        if (! $this->file_size_bytes) return null;
        $units = ['o', 'Ko', 'Mo', 'Go'];
        $i = 0; $size = $this->file_size_bytes;
        while ($size >= 1024 && $i < count($units) - 1) { $size /= 1024; $i++; }
        return round($size, 1) . ' ' . $units[$i];
    }

    public function hasFile(): bool
    {
        return $this->file_path && \Illuminate\Support\Facades\Storage::disk('local')->exists($this->file_path);
    }

    public function getKeywordsStringAttribute(): string
    {
        return implode(', ', $this->keywords ?? []);
    }
}
