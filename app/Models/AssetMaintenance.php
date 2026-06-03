<?php

namespace App\Models;

use App\Enums\MaintenanceType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetMaintenance extends Model
{
    protected $table = 'asset_maintenance';

    protected $fillable = [
        'asset_id',
        'performed_by',
        'type',
        'description',
        'cost',
        'performed_at',
        'next_due_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => MaintenanceType::class,
            'cost' => 'decimal:2',
            'performed_at' => 'datetime',
            'next_due_at' => 'datetime',
        ];
    }

    // ─── Relationships ───────────────────────────────────────

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function performer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    // ─── Helpers ─────────────────────────────────────────────

    public function isDue(): bool
    {
        return $this->next_due_at && $this->next_due_at->isPast();
    }
}
