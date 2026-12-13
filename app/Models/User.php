<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'nis', 'rayon_id', 'rombel_id', 'total_points'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'total_points' => 'integer',
        ];
    }

    public function rayon(): BelongsTo
    {
        return $this->belongsTo(Rayon::class);
    }

    public function rombel(): BelongsTo
    {
        return $this->belongsTo(Rombel::class);
    }

    public function wasteTransactions(): HasMany
    {
        return $this->hasMany(WasteTransaction::class, 'student_id');
    }

    public function recordedWasteTransactions(): HasMany
    {
        return $this->hasMany(WasteTransaction::class, 'officer_id');
    }

    public function ecoLedgers(): HasMany
    {
        return $this->hasMany(EcoLedger::class);
    }

    public function userAchievements(): HasMany
    {
        return $this->hasMany(UserAchievement::class);
    }

    public function achievements(): BelongsToMany
    {
        return $this->belongsToMany(Achievement::class, 'user_achievements')
            ->withPivot('unlocked_at')
            ->withTimestamps();
    }

    public function inventoryMutations(): HasMany
    {
        return $this->hasMany(InventoryMutation::class, 'officer_id');
    }

    public function isScheduledOfficerToday(): bool
    {
        if ($this->role !== 'siswa' || $this->rombel_id === null) {
            return false;
        }

        return WeeklyRombelSchedule::forDate(today())?->rombel_id === $this->rombel_id;
    }

    public function hasOperationalAccess(): bool
    {
        return $this->role === 'admin' || $this->isScheduledOfficerToday();
    }
}
