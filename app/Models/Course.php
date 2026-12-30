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

    /* START: recommendedBooks - Returns authoritative textbook references mapped to this course subject (zero migration) */
    public function getRecommendedBooksAttribute(): array
    {
        $title = strtolower((string) $this->title);

        if (str_contains($title, 'csme 101a') || str_contains($title, 'advanced operating')) {
            return [
                ['title' => 'Operating System Concepts', 'author' => 'Silberschatz, Galvin & Gagne', 'chapters' => 'Ch. 1–2 (OS Structure), Ch. 5–6 (Multi-Processor & Sync)'],
                ['title' => 'Modern Operating Systems', 'author' => 'Andrew S. Tanenbaum & Herbert Bos', 'chapters' => 'Ch. 1 (Microkernel vs Monolithic), Ch. 8 (Distributed Systems)'],
                ['title' => 'Distributed Systems: Principles & Paradigms', 'author' => 'Tanenbaum & Van Steen', 'chapters' => 'Ch. 4 (RPC/RMI), Ch. 6 (Logical & Vector Clocks), DSM'],
                ['title' => 'Hadoop: The Definitive Guide', 'author' => 'Tom White', 'chapters' => 'Ch. 2–3 (MapReduce & HDFS Architecture)'],
            ];
        }

        if (str_contains($title, 'csme 102a') || str_contains($title, 'algorithm')) {
            return [
                ['title' => 'Introduction to Algorithms (CLRS)', 'author' => 'Cormen, Leiserson, Rivest & Stein', 'chapters' => 'Ch. 26 (Network Flow), Ch. 31 (Number Theory), Ch. 34 (NP-Completeness)'],
                ['title' => 'Introduction to the Theory of Computation', 'author' => 'Michael Sipser', 'chapters' => 'Ch. 3 (Turing Machines), Ch. 7 (Complexity & Cook-Levin Theorem)'],
                ['title' => 'Randomized Algorithms', 'author' => 'Motwani & Raghavan', 'chapters' => 'Ch. 1 (Las Vegas vs Monte Carlo), Ch. 10 (Min-Cut)'],
            ];
        }

        if (str_contains($title, 'csme 103a') || str_contains($title, 'computer network')) {
            return [
                ['title' => 'Computer Networking: A Top-Down Approach', 'author' => 'Kurose & Ross', 'chapters' => 'Ch. 3 (TCP Congestion Control), Ch. 4–5 (Multicast & QoS)'],
                ['title' => 'Data Communications and Networking', 'author' => 'Behrouz A. Forouzan', 'chapters' => 'Ch. 11 (HDLC & Flow Control), Ch. 24 (QoS, IntServ/DiffServ)'],
                ['title' => 'Computer Networks', 'author' => 'Andrew S. Tanenbaum', 'chapters' => 'Ch. 5 (Routing, Mobile IP), Ch. 7 (SNMP / Network Management)'],
            ];
        }

        if (str_contains($title, 'csme 104a') || str_contains($title, 'machine learning')) {
            return [
                ['title' => 'Machine Learning', 'author' => 'Tom M. Mitchell', 'chapters' => 'Ch. 1–2 (Inductive Bias), Ch. 3 (Decision Trees), Ch. 6 (Bayes)'],
                ['title' => 'Pattern Recognition and Machine Learning', 'author' => 'Christopher M. Bishop', 'chapters' => 'Ch. 7 (SVMs & Kernels), Ch. 9 (EM & GMM), Ch. 13 (HMM)'],
                ['title' => 'Hands-On Machine Learning', 'author' => 'Aurélien Géron', 'chapters' => 'Ch. 4 (Gradient Descent), Ch. 7 (Ensembles), Ch. 10 (Neural Nets)'],
            ];
        }

        if (str_contains($title, 'dbms')) {
            return [
                ['title' => 'Database System Concepts', 'author' => 'Korth, Silberschatz & Sudarshan', 'chapters' => 'Ch. 2–3 (SQL), Ch. 7 (Normalization), Ch. 14–15 (Transactions)'],
                ['title' => 'Fundamentals of Database Systems', 'author' => 'Elmasri & Navathe', 'chapters' => 'Ch. 3–4 (ER Modeling), Ch. 17 (B+ Trees & Indexing)'],
            ];
        }

        if (str_contains($title, 'operating system') || str_contains($title, 'gate')) {
            return [
                ['title' => 'Operating System Concepts', 'author' => 'Silberschatz, Galvin & Gagne', 'chapters' => 'Ch. 5 (CPU Scheduling), Ch. 6–8 (Sync & Deadlocks), Ch. 9–10 (Paging)'],
                ['title' => 'Operating Systems: Internals & Design Principles', 'author' => 'William Stallings', 'chapters' => 'Memory Management & Disk Scheduling Numericals'],
            ];
        }

        return [
            ['title' => 'Official Syllabus & Previous Year Papers', 'author' => 'University / Exam Board', 'chapters' => 'Upload PDFs inside your AI Notebook Studio for grounded Q&A'],
            ['title' => 'AI-Generated Books & Videos Guide', 'author' => 'Mudgal-Study Studio', 'chapters' => 'Open Studio → Books & Videos for chapter-wise textbook mapping'],
        ];
    }
    /* END: recommendedBooks */

    /* START: goalTypeLabel - Human-readable label for the course goal type */
    public function getGoalTypeLabelAttribute(): string
    {
        return self::GOAL_TYPES[$this->goal_type] ?? ucfirst(str_replace('_', ' ', $this->goal_type));
    }
    /* END: goalTypeLabel */
}
/* END: Course Model */
