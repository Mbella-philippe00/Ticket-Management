<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssetLocation extends Model
{
    protected $fillable = [
        'name',
        'building',
        'floor',
        'room',
    ];

    // ─── Relationships ───────────────────────────────────────

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class, 'location_id');
    }

    // ─── Helpers ─────────────────────────────────────────────

    public function getFullLocationAttribute(): string
    {
        $parts = array_filter([
            $this->building,
            $this->floor ? "Étage {$this->floor}" : null,
            $this->room ? "Salle {$this->room}" : null,
        ]);

        return $this->name . ($parts ? ' — ' . implode(', ', $parts) : '');
    }
}
