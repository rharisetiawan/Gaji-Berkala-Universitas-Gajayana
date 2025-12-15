<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalaryHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'grade',
        'basic_salary',
        'tmt_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'basic_salary' => 'decimal:2',
            'tmt_date' => 'date',
        ];
    }

    /**
     * Get the user for this history
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
