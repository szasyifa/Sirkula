<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'unit', 'points_per_kg', 'carbon_factor'])]
class WasteCategory extends Model
{
    protected function casts(): array
    {
        return [
            'points_per_kg' => 'integer',
            'carbon_factor' => 'decimal:2',
        ];
    }

    public function wasteTransactions(): HasMany
    {
        return $this->hasMany(WasteTransaction::class);
    }
}
