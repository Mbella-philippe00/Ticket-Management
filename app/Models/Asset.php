<?php

namespace App\Models;

use App\Enums\AssetStatus;
use App\Enums\AssetType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asset extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'asset_tag',
        'name',
        'type',
        'brand',
        'model',
        'serial_number',
        'status',
        'assigned_to',
        'location_id',
        'purchase_date',
        'warranty_until',
        'purchase_price',
        'ip_address',
        'mac_address',
        'os_name',
        'os_version',
        'cpu',
        'ram_gb',
        'storage_gb',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'type' => AssetType::class,
            'status' => AssetStatus::class,
            'purchase_date' => 'date',
            'warranty_until' => 'date',
            'purchase_price' => 'decimal:2',
            'ram_gb' => 'integer',
            'storage_gb' => 'integer',
        ];
    }

    // ─── Relationships ───────────────────────────────────────

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(AssetLocation::class, 'location_id');
    }

    public function maintenances(): HasMany
    {
        return $this->hasMany(AssetMaintenance::class)->orderByDesc('performed_at');
    }

    public function tickets(): BelongsToMany
    {
        return $this->belongsToMany(Ticket::class, 'asset_ticket');
    }

    // ─── Scopes ──────────────────────────────────────────────

    public function scopeInUse($query)
    {
        return $query->where('status', AssetStatus::InUse->value);
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', AssetStatus::Available->value);
    }

    public function scopeOfType($query, AssetType $type)
    {
        return $query->where('type', $type->value);
    }

    // ─── Helpers ─────────────────────────────────────────────

    public function isUnderWarranty(): bool
    {
        return $this->warranty_until && $this->warranty_until->isFuture();
    }

    public function getWarrantyDaysRemainingAttribute(): ?int
    {
        if (!$this->warranty_until) {
            return null;
        }

        return (int) now()->diffInDays($this->warranty_until, false);
    }
}
