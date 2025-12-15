<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KgbSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'status',
        'old_salary',
        'new_salary',
        'tmt_target',
        'file_skp',
        'file_cover_letter_signed',
    ];

    protected function casts(): array
    {
        return [
            'old_salary' => 'decimal:2',
            'new_salary' => 'decimal:2',
            'tmt_target' => 'date',
        ];
    }

    /**
     * Get the user for this submission
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the priority status badge
     * CRITICAL: > 4 years overdue
     * TELAT: > 0 days overdue  
     * SEGERA: Due within 3 months
     * AMAN: Due > 3 months from now
     */
    public function getPriorityAttribute(): string
    {
        $now = Carbon::now();
        $tmtTarget = Carbon::parse($this->tmt_target);
        $diffDays = $now->diffInDays($tmtTarget, false);

        if ($diffDays < -1460) { // More than 4 years (4*365 = 1460)
            return 'CRITICAL';
        } elseif ($diffDays < 0) {
            return 'TELAT';
        } elseif ($diffDays <= 90) {
            return 'SEGERA';
        } else {
            return 'AMAN';
        }
    }

    /**
     * Check if this submission is overdue
     */
    public function isOverdue(): bool
    {
        return Carbon::now()->gt(Carbon::parse($this->tmt_target));
    }

    /**
     * Calculate the next TMT date (always +2 years from current target)
     */
    public function calculateNextTmtDate(): Carbon
    {
        return Carbon::parse($this->tmt_target)->addYears(2);
    }
}
