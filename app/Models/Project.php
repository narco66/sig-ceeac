<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;

class Project extends Model implements Auditable
{
    use HasFactory, AuditableTrait, SoftDeletes;

    protected $fillable = [
        'lead_user_id', 'organisation_id', 'domain_id',
        'code', 'title', 'description', 'objectives',
        'status', 'priority', 'start_date', 'end_date',
        'budget', 'currency_code', 'is_public', 'progress_percent',
        'metadata',
    ];

    protected $casts = [
        'is_public'        => 'boolean',
        'start_date'       => 'date',
        'end_date'         => 'date',
        'budget'           => 'decimal:2',
        'progress_percent' => 'integer',
        'metadata'         => 'array',
    ];

    public function leadUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'lead_user_id');
    }

    public function organisation(): BelongsTo
    {
        return $this->belongsTo(Organisation::class);
    }

    public function domain(): BelongsTo
    {
        return $this->belongsTo(ThematicDomain::class, 'domain_id');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'project_members')
                    ->withPivot('role', 'joined_at')
                    ->withTimestamps();
    }

    public function countries(): BelongsToMany
    {
        return $this->belongsToMany(Country::class, 'project_country');
    }

    public function layers(): BelongsToMany
    {
        return $this->belongsToMany(SigLayer::class, 'project_layer');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['active', 'on_hold']);
    }
}
