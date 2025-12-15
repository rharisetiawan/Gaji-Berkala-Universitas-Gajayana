<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nip',
        'name',
        'email',
        'password',
        'unit_kerja',
        'role',
        'current_grade_id',
        'last_tmt_date',
        'next_tmt_date',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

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
            'last_tmt_date' => 'date',
            'next_tmt_date' => 'date',
        ];
    }

    /**
     * Check if user can access Filament panel
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return in_array($this->role, ['admin_hr', 'yayasan']);
    }

    /**
     * Get current salary grade
     */
    public function currentGrade(): BelongsTo
    {
        return $this->belongsTo(SalaryMatrix::class, 'current_grade_id');
    }

    /**
     * Get salary histories
     */
    public function salaryHistories(): HasMany
    {
        return $this->hasMany(SalaryHistory::class);
    }

    /**
     * Get KGB submissions
     */
    public function kgbSubmissions(): HasMany
    {
        return $this->hasMany(KgbSubmission::class);
    }
}
