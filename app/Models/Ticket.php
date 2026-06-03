<?php

namespace App\Models;

use App\Enums\TicketPriority;
use App\Enums\TicketSource;
use App\Enums\TicketStatus;
use App\Enums\TicketType;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use HasFactory, HasUlids, SoftDeletes;

    protected $fillable = [
        'reference',
        'title',
        'description',
        'status',
        'priority',
        'type',
        'category_id',
        'requester_id',
        'assignee_id',
        'team_id',
        'department_id',
        'sla_policy_id',
        'due_at',
        'first_response_at',
        'resolved_at',
        'closed_at',
        'satisfaction_score',
        'parent_ticket_id',
        'source',
    ];

    protected function casts(): array
    {
        return [
            'status' => TicketStatus::class,
            'priority' => TicketPriority::class,
            'type' => TicketType::class,
            'source' => TicketSource::class,
            'due_at' => 'datetime',
            'first_response_at' => 'datetime',
            'resolved_at' => 'datetime',
            'closed_at' => 'datetime',
            'satisfaction_score' => 'integer',
        ];
    }

    // ─── Relationships ───────────────────────────────────────

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function slaPolicy(): BelongsTo
    {
        return $this->belongsTo(SlaPolicy::class);
    }

    public function parentTicket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class, 'parent_ticket_id');
    }

    public function childTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'parent_ticket_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(TicketComment::class)->orderBy('created_at');
    }

    public function publicComments(): HasMany
    {
        return $this->hasMany(TicketComment::class)
            ->where('is_internal', false)
            ->orderBy('created_at');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(TicketAttachment::class);
    }

    public function history(): HasMany
    {
        return $this->hasMany(TicketHistory::class)->orderByDesc('created_at');
    }

    public function watchers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'ticket_watchers');
    }

    public function assets(): BelongsToMany
    {
        return $this->belongsToMany(Asset::class, 'asset_ticket');
    }

    public function breaches(): HasMany
    {
        return $this->hasMany(SlaBreach::class);
    }

    // ─── Scopes ──────────────────────────────────────────────

    public function scopeOpen($query)
    {
        return $query->whereIn('status', [
            TicketStatus::Open->value,
            TicketStatus::InProgress->value,
            TicketStatus::Pending->value,
        ]);
    }

    public function scopeClosed($query)
    {
        return $query->whereIn('status', [
            TicketStatus::Resolved->value,
            TicketStatus::Closed->value,
        ]);
    }

    public function scopeUnassigned($query)
    {
        return $query->whereNull('assignee_id');
    }

    public function scopeAssignedTo($query, User $user)
    {
        return $query->where('assignee_id', $user->id);
    }

    public function scopeRequestedBy($query, User $user)
    {
        return $query->where('requester_id', $user->id);
    }

    public function scopeForTeam($query, Team $team)
    {
        return $query->where('team_id', $team->id);
    }

    public function scopeOverdue($query)
    {
        return $query->open()
            ->whereNotNull('due_at')
            ->where('due_at', '<', now());
    }

    public function scopePriority($query, TicketPriority $priority)
    {
        return $query->where('priority', $priority->value);
    }

    // ─── Helpers ─────────────────────────────────────────────

    public function isOpen(): bool
    {
        return in_array($this->status, TicketStatus::openStatuses());
    }

    public function isClosed(): bool
    {
        return in_array($this->status, TicketStatus::closedStatuses());
    }

    public function isOverdue(): bool
    {
        return $this->due_at && $this->isOpen() && $this->due_at->isPast();
    }

    public function isAssigned(): bool
    {
        return !is_null($this->assignee_id);
    }

    public function getSlaRemainingAttribute(): ?int
    {
        if (!$this->due_at || !$this->isOpen()) {
            return null;
        }

        return (int) now()->diffInMinutes($this->due_at, false);
    }

    public function getSlaPercentageAttribute(): ?float
    {
        if (!$this->due_at || !$this->sla_policy_id) {
            return null;
        }

        $totalMinutes = $this->slaPolicy->resolution_time_minutes;
        $elapsed = $this->created_at->diffInMinutes(now());

        return min(100, round(($elapsed / $totalMinutes) * 100, 1));
    }
}
