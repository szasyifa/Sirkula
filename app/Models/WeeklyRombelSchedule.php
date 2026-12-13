<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['day_of_week', 'week_type', 'rombel_id', 'guru_id'])]
class WeeklyRombelSchedule extends Model
{
    public function rombel(): BelongsTo
    {
        return $this->belongsTo(Rombel::class);
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public static function forDate(Carbon $date): ?self
    {
        return static::with('rombel')
            ->where('day_of_week', $date->dayOfWeekIso)
            ->where('week_type', $date->isoWeek % 2 === 0 ? 'genap' : 'ganjil')
            ->first();
    }
}
