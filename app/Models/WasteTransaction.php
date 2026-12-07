<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

#[Fillable([
    'student_id',
    'rayon_id',
    'waste_category_id',
    'weight',
    'points',
    'carbon',
    'officer_id',
    'deposited_at',
    'voided_at',
])]
class WasteTransaction extends Model
{
    protected function casts(): array
    {
        return [
            'weight' => 'decimal:2',
            'points' => 'integer',
            'carbon' => 'decimal:2',
            'deposited_at' => 'datetime',
            'voided_at' => 'datetime',
        ];
    }

    /**
     * Exclude voided transactions from reports, rankings, and dashboards.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('voided_at');
    }

    /**
     * Return distinct YYYY-MM deposit periods ordered from newest to oldest.
     */
    public static function availableMonths(): Collection
    {
        $expression = match (DB::getDriverName()) {
            'sqlite' => "strftime('%Y-%m', deposited_at)",
            'pgsql' => "to_char(deposited_at, 'YYYY-MM')",
            default => "DATE_FORMAT(deposited_at, '%Y-%m')",
        };

        return static::active()
            ->selectRaw("{$expression} as ym")
            ->distinct()
            ->orderByDesc('ym')
            ->pluck('ym')
            ->filter()
            ->values();
    }

    /**
     * Filter transactions to a specific YYYY-MM period when provided.
     */
    public function scopeForMonth(Builder $query, ?string $month): Builder
    {
        if ($month !== null && preg_match('/^\d{4}-\d{2}$/', $month) === 1) {
            [$year, $monthNum] = explode('-', $month);
            $query->whereYear('deposited_at', (int) $year)
                ->whereMonth('deposited_at', (int) $monthNum);
        }

        return $query;
    }

    public function isVoided(): bool
    {
        return $this->voided_at !== null;
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class);
    }

    public function wasteCategory(): BelongsTo
    {
        return $this->belongsTo(WasteCategory::class);
    }

    public function officer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'officer_id');
    }

    public function ecoLedger(): HasOne
    {
        return $this->hasOne(EcoLedger::class);
    }
}
