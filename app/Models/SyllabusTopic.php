<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/* START: SyllabusTopic Model - Represents a single syllabus unit topic with priority, study status, and cached lesson/diagram content */
class SyllabusTopic extends Model
{
    use HasFactory;

    public const PRIORITY_HIGH = 'high';
    public const PRIORITY_MEDIUM = 'medium';
    public const PRIORITY_LOW = 'low';

    public const STATUS_PENDING = 'pending';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_MASTERED = 'mastered';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'course_id',
        'unit_name',
        'topic_title',
        'video_url',
        'notes_pdf_path',
        'duration_minutes',
        'priority',
        'order_index',
        'status',
        'lesson_content',
        'mermaid_diagram',
    ];

    /* START: casts - Cast numeric index field */
    protected function casts(): array
    {
        return [
            'order_index' => 'integer',
            'duration_minutes' => 'integer',
        ];
    }
    /* END: casts */

    /* START: course - Parent course containing this topic */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
    /* END: course */

    /* START: practiceAttempts - All practice quiz attempts recorded for this topic */
    public function practiceAttempts(): HasMany
    {
        return $this->hasMany(PracticeAttempt::class, 'topic_id')->latest();
    }
    /* END: practiceAttempts */

    /* START: youtubeEmbedUrl - Safely extract YouTube embed URL from watch/youtu.be/embed links */
    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        $url = trim((string) $this->video_url);
        if ($url === '') {
            return null;
        }

        if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $matches)) {
            return 'https://www.youtube-nocookie.com/embed/' . $matches[1];
        }

        return null;
    }
    /* END: youtubeEmbedUrl */

    /* START: hasCachedLesson - Verify whether lesson content and diagram are already cached */
    public function hasCachedLesson(): bool
    {
        return ! empty(trim((string) $this->lesson_content));
    }
    /* END: hasCachedLesson */
}
/* END: SyllabusTopic Model */
