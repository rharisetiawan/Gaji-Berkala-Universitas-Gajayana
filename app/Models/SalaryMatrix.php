<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalaryMatrix extends Model
{
    use HasFactory;

    protected $fillable = [
        'grade',
        'years',
        'basic_salary',
        'category',
    ];

    protected function casts(): array
    {
        return [
            'basic_salary' => 'decimal:2',
            'years' => 'integer',
        ];
    }

    /**
     * Get users with this grade
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'current_grade_id');
    }
}
