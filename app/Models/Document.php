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

class Document extends Model implements Auditable
{
    use HasFactory, AuditableTrait, SoftDeletes, HasWorkflow;

    protected $fillable = [
        'uploaded_by', 'organisation_id', 'project_id', 'domain_id',
        'title', 'reference', 'description', 'type', 'status', 'access_type',
        'file_path', 'file_name', 'file_mime', 'file_size_bytes', 'file_hash',
        'language', 'document_date', 'publication_date', 'author',
        'version', 'parent_version_id',
        'download_count', 'view_count',
        'validation_notes', 'validated_by', 'validated_at',
        'metadata',
    ];

    protected $casts = [
        'document_date'    => 'date',
        'publication_date' => 'date',
        'validated_at'     => 'datetime',
        'metadata'         => 'array',
        'file_size_bytes'  => 'integer',
        'version'          => 'integer',
    ];

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function organisation(): BelongsTo
    {
        return $this->belongsTo(Organisation::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function domain(): BelongsTo
    {
        return $this->belongsTo(ThematicDomain::class, 'domain_id');
    }

    public function countries(): BelongsToMany
    {
        return $this->belongsToMany(Country::class, 'document_country');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function getFileSizeLabelAttribute(): string
    {
        $bytes = $this->file_size_bytes ?? 0;
        if ($bytes < 1024) return "{$bytes} o";
        if ($bytes < 1048576) return round($bytes / 1024, 1) . ' Ko';
        return round($bytes / 1048576, 1) . ' Mo';
    }
}
