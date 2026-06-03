<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketHistory extends Model
{
    protected $table = 'ticket_history';

    protected $fillable = [
        'ticket_id',
        'user_id',
        'event',
        'old_values',
        'new_values',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
        ];
    }

    // ─── Relationships ───────────────────────────────────────

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ─── Helpers ─────────────────────────────────────────────

    public function getEventLabelAttribute(): string
    {
        return match ($this->event) {
            'created' => 'Ticket créé',
            'updated' => 'Ticket modifié',
            'assigned' => 'Ticket assigné',
            'commented' => 'Commentaire ajouté',
            'status_changed' => 'Statut modifié',
            'priority_changed' => 'Priorité modifiée',
            'closed' => 'Ticket clôturé',
            'reopened' => 'Ticket réouvert',
            default => ucfirst($this->event),
        };
    }
}
