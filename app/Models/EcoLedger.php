<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'waste_transaction_id',
    'type',
    'points',
    'balance_after',
    'description',
])]
class EcoLedger extends Model
{
    protected function casts(): array
    {
        return [
            'points' => 'integer',
            'balance_after' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function wasteTransaction(): BelongsTo
    {
        return $this->belongsTo(WasteTransaction::class);
    }
}
