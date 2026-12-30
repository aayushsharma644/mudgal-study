<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/* START: Course Model - Represents a personalized exam preparation track or skill mastery roadmap */
class Course extends Model
{
    use HasFactory;

    public const GOAL_TYPES = [
        'competitive_exam' => 'Competitive Exam',
        'university_exam' => 'University Exam',
        'skill_mastery' => 'Skill Mastery',
    ];

    public const VISIBILITY_PRIVATE = 'private';
    public const VISIBILITY_PUBLIC = 'public';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'goal_type',
        'visibility',
        'is_official',
        'price_inr',
        'level',
        'forked_from_course_id',
        'forks_count',
        'title',
        'description',
        'syllabus_pdf_path',
        'past_paper_pdf_path',
        'exam_pattern_summary',
    ];

    /* START: casts - Decode JSON exam pattern summary automatically */
    protected function casts(): array
    {
        return [
            'exam_pattern_summary' => 'array',
            'is_official' => 'boolean',
            'price_inr' => 'integer',
        ];
    }
    /* END: casts */

    /* START: user - Learner who owns this course */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    /* END: user */

    /* START: topics - Ordered list of syllabus topics belonging to this course */
    public function topics(): HasMany
    {
        return $this->hasMany(SyllabusTopic::class)->orderBy('order_index');
    }
    /* END: topics */

    /* START: sources - NotebookLM-style uploaded/pasted/linked sources belonging to this course */
    public function sources(): HasMany
    {
        return $this->hasMany(CourseSource::class)->latest();
    }
    /* END: sources */

    /* START: studioArtifacts - Saved Studio outputs (Notes, Books & Videos, Audio, Mind Map, FAQs) */
    public function studioArtifacts(): HasMany
    {
        return $this->hasMany(CourseStudioArtifact::class)->latest();
    }
    /* END: studioArtifacts */

    /* START: chatMessages - Persisted Notebook chat conversation with feedback */
    public function chatMessages(): HasMany
    {
        return $this->hasMany(CourseChatMessage::class)->oldest();
    }
    /* END: chatMessages */

    /* START: forkedFrom - Original public course this notebook was forked from */
    public function forkedFrom(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'forked_from_course_id');
    }
    /* END: forkedFrom */

    /* START: enrollments - Students enrolled in this official course */
    public function enrollments(): HasMany
    {
        return $this->hasMany(CourseEnrollment::class);
    }
    /* END: enrollments */

    /* START: scopeOfficial - Query teacher-published structured courses */
    public function scopeOfficial($query)
    {
        return $query->where('is_official', true);
    }
    /* END: scopeOfficial */

    /* START: isEnrolledBy - Check whether a given user is enrolled in this course */
    public function isEnrolledBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $this->enrollments()->where('user_id', $user->id)->exists();
    }
    /* END: isEnrolledBy */

    /* START: scopePublic - Query only publicly shared notebooks */
    public function scopePublic($query)
    {
        return $query->where('visibility', self::VISIBILITY_PUBLIC);
    }
    /* END: scopePublic */

    /* START: isPublic - Check whether this notebook is publicly discoverable */
    public function isPublic(): bool
    {
        return $this->visibility === self::VISIBILITY_PUBLIC;
    }
    /* END: isPublic */

    /* START: practiceAttempts - All quiz attempts logged across every topic in this course */
    public function practiceAttempts(): HasManyThrough
    {
        return $this->hasManyThrough(
            PracticeAttempt::class,
            SyllabusTopic::class,
            'course_id',
            'topic_id'
        );
    }
    /* END: practiceAttempts */

    /* START: hasUploadedDocuments - Check whether syllabus or past paper PDFs were supplied */
    public function hasUploadedDocuments(): bool
    {
        return ! empty($this->syllabus_pdf_path) || ! empty($this->past_paper_pdf_path);
    }
    /* END: hasUploadedDocuments */

    /* START: masteryPercentage - Compute percentage of topics marked as mastered */
    public function getMasteryPercentageAttribute(): int
    {
        $total = $this->topics()->count();

        if ($total === 0) {
            return 0;
        }

        $mastered = $this->topics()->where('status', SyllabusTopic::STATUS_MASTERED)->count();

        return (int) round(($mastered / $total) * 100);
    }
    /* END: masteryPercentage */

    /* START: goalTypeLabel - Human-readable label for the course goal type */
    public function getGoalTypeLabelAttribute(): string
    {
        return self::GOAL_TYPES[$this->goal_type] ?? ucfirst(str_replace('_', ' ', $this->goal_type));
    }
    /* END: goalTypeLabel */
}
/* END: Course Model */
