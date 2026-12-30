<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/* START: Student Model - Dedicated students table profile linked 1:1 to users */
class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone',
        'college_or_city',
        'parent_phone',
        'target_exam',
        'preferred_language',
        'daily_study_minutes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'daily_study_minutes' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
/* END: Student Model */
