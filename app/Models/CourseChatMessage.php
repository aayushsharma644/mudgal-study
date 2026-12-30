<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/* START: CourseChatMessage Model - Persisted Gemini Notebook chat history w/ citations, thoughts, and thumbs feedback */
class CourseChatMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'user_id',
        'role',
        'content',
        'citations',
        'thoughts',
        'feedback',
    ];

    protected function casts(): array
    {
        return [
            'citations' => 'array',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
/* END: CourseChatMessage Model */
