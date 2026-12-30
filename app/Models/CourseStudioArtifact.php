<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/* START: CourseStudioArtifact Model - Persisted Studio outputs (Audio Overview, Books & Videos, FAQs, Study Plan, Mind Map, Briefing Doc, Notes) */
class CourseStudioArtifact extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'user_id',
        'tool_key',
        'title',
        'content',
        'source_count',
        'is_unread',
    ];

    protected function casts(): array
    {
        return [
            'source_count' => 'integer',
            'is_unread' => 'boolean',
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
/* END: CourseStudioArtifact Model */
