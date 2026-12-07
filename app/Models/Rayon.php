<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;

#[Fillable(['name'])]
class Rayon extends Model
{
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(User::class)->where('role', 'siswa');
    }

    public function pembimbing(): HasOne
    {
        return $this->hasOne(User::class)->where('role', 'pembimbing');
    }

    public function wasteTransactions(): HasMany
    {
        return $this->hasMany(WasteTransaction::class);
    }

    public function activeWasteTransactions(): HasMany
    {
        return $this->hasMany(WasteTransaction::class)->whereNull('voided_at');
    }

    public function inventoryMutations(): HasMany
    {
        return $this->hasMany(InventoryMutation::class);
    }

    /**
     * Single source of truth for rayon collective points: sum of active waste transactions per rayon_id.
     */
    public function collectivePoints(): int
    {
        if (array_key_exists('active_waste_transactions_sum_points', $this->attributes)) {
            return (int) ($this->attributes['active_waste_transactions_sum_points'] ?? 0);
        }

        return (int) $this->activeWasteTransactions()->sum('points');
    }

    /**
     * Return all rayons ordered by collective transaction points descending.
     */
    public static function rankedWithPoints(): Collection
    {
        return static::with(['pembimbing', 'students'])
            ->withSum('activeWasteTransactions', 'points')
            ->get()
            ->sortBy([
                fn (self $a, self $b) => $b->collectivePoints() <=> $a->collectivePoints(),
                fn (self $a, self $b) => $a->name <=> $b->name,
            ])
            ->values();
    }
}
