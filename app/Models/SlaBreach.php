<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SlaBreach extends Model
{
    protected $fillable = [
        'ticket_id',
        'policy_id',
        'breach_type',
        'breached_at',
        'notified_at',
    ];

    protected function casts(): array
    {
        return [
            'breached_at' => 'datetime',
            'notified_at' => 'datetime',
        ];
    }

    // ─── Relationships ───────────────────────────────────────

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function policy(): BelongsTo
    {
        return $this->belongsTo(SlaPolicy::class, 'policy_id');
    }

    // ─── Scopes ──────────────────────────────────────────────

    public function scopeResponse($query)
    {
        return $query->where('breach_type', 'response');
    }

    public function scopeResolution($query)
    {
        return $query->where('breach_type', 'resolution');
    }

    public function scopeUnnotified($query)
    {
        return $query->whereNull('notified_at');
    }
}
