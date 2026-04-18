<?php

namespace App\Models;

use App\Enums\ImportStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ImportJob extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'import_jobs';

    protected $fillable = [
        'user_id', 'sig_layer_id', 'name',
        'source_format', 'source_file_path', 'source_file_name', 'source_file_size',
        'target_table', 'geometry_column', 'geometry_type', 'srid',
        'csv_delimiter', 'csv_lon_column', 'csv_lat_column', 'csv_encoding',
        'status', 'total_features', 'imported_features', 'failed_features',
        'skipped_features', 'progress_pct', 'column_mapping', 'errors',
        'error_message', 'validation_report', 'started_at', 'completed_at',
    ];

    protected $casts = [
        'status'          => ImportStatus::class,
        'column_mapping'  => 'array',
        'errors'          => 'array',
        'started_at'      => 'datetime',
        'completed_at'    => 'datetime',
        'source_file_size'=> 'integer',
        'total_features'  => 'integer',
        'imported_features'=> 'integer',
        'failed_features' => 'integer',
        'skipped_features'=> 'integer',
        'progress_pct'    => 'integer',
        'srid'            => 'integer',
    ];

    // ── Relations ────────────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function layer(): BelongsTo
    {
        return $this->belongsTo(SigLayer::class, 'sig_layer_id');
    }

    // ── Scopes ───────────────────────────────────────────────────────────────

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopePending($query)
    {
        return $query->where('status', ImportStatus::Pending->value);
    }

    // ── Accessors ────────────────────────────────────────────────────────────

    public function getFileSizeHumanAttribute(): ?string
    {
        if (! $this->source_file_size) return null;
        $units = ['o', 'Ko', 'Mo', 'Go'];
        $i = 0;
        $size = $this->source_file_size;
        while ($size >= 1024 && $i < count($units) - 1) {
            $size /= 1024;
            $i++;
        }
        return round($size, 1) . ' ' . $units[$i];
    }

    public function getDurationAttribute(): ?string
    {
        if (! $this->started_at) return null;
        $end = $this->completed_at ?? now();
        $seconds = $this->started_at->diffInSeconds($end);
        if ($seconds < 60) return "{$seconds}s";
        $min = intdiv($seconds, 60);
        $sec = $seconds % 60;
        return "{$min}m {$sec}s";
    }

    public function isRunning(): bool
    {
        return $this->status === ImportStatus::Processing;
    }

    public function canCancel(): bool
    {
        return in_array($this->status, [ImportStatus::Pending, ImportStatus::Processing]);
    }

    public function getFormatLabelAttribute(): string
    {
        return match($this->source_format) {
            'geojson'   => 'GeoJSON',
            'csv'       => 'CSV',
            'shapefile' => 'Shapefile (ZIP)',
            'gpkg'      => 'GeoPackage',
            'kml'       => 'KML',
            default     => strtoupper($this->source_format),
        };
    }
}
