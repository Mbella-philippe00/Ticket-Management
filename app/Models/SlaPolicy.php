<?php

namespace App\Models;

use App\Enums\TicketPriority;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SlaPolicy extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'priority',
        'response_time_minutes',
        'resolution_time_minutes',
        'business_hours_only',
        'escalation_rules',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'priority' => TicketPriority::class,
            'response_time_minutes' => 'integer',
            'resolution_time_minutes' => 'integer',
            'business_hours_only' => 'boolean',
            'escalation_rules' => 'array',
            'is_active' => 'boolean',
        ];
    }

    // ─── Relationships ───────────────────────────────────────

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function breaches(): HasMany
    {
        return $this->hasMany(SlaBreach::class, 'policy_id');
    }

    // ─── Scopes ──────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForPriority($query, TicketPriority $priority)
    {
        return $query->where('priority', $priority->value);
    }

    // ─── Helpers ─────────────────────────────────────────────

    public function getResponseTimeFormattedAttribute(): string
    {
        $hours = intdiv($this->response_time_minutes, 60);
        $minutes = $this->response_time_minutes % 60;

        if ($hours > 0 && $minutes > 0) {
            return "{$hours}h {$minutes}min";
        } elseif ($hours > 0) {
            return "{$hours}h";
        }

        return "{$minutes}min";
    }

    public function getResolutionTimeFormattedAttribute(): string
    {
        $hours = intdiv($this->resolution_time_minutes, 60);
        $minutes = $this->resolution_time_minutes % 60;

        if ($hours > 0 && $minutes > 0) {
            return "{$hours}h {$minutes}min";
        } elseif ($hours > 0) {
            return "{$hours}h";
        }

        return "{$minutes}min";
    }
}
