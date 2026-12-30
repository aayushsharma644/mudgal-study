<?php

namespace App\Services;

use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\PracticeAttempt;
use App\Models\SyllabusTopic;
use App\Models\User;
use Illuminate\Support\Collection;

/* START: MentorEngine - Zero-cost proactive DB-backed AI Mentor snapshot (Daily target, weak topics, readiness, streak) */
class MentorEngine
{
    /**
     * Build a live, fast Mentor snapshot directly from MySQL (no slow Gemini call on page load).
     *
     * @return array<string, mixed>
     */
    public function buildFor(User $user): array
    {
        $profile = $user->learningProfile()->firstOrCreate(
            ['user_id' => $user->id],
            [
                'preferred_language' => 'Hinglish',
                'learning_style' => 'visual_diagrams',
                'current_level' => 'beginner',
                'daily_study_minutes' => 30,
            ]
        );

        $dailyMinutes = (int) ($profile->daily_study_minutes ?: 30);
        $targetLessonCount = $dailyMinutes >= 90 ? 3 : ($dailyMinutes >= 45 ? 2 : 1);

        $ownedIds = $user->courses()->pluck('id');
        $enrolledIds = CourseEnrollment::where('user_id', $user->id)->pluck('course_id');
        $allCourseIds = $ownedIds->merge($enrolledIds)->unique()->values();

        /** @var Collection<int, Course> $courses */
        $courses = $allCourseIds->isNotEmpty()
            ? Course::with(['topics' => fn ($q) => $q->orderBy('order_index')])
                ->whereIn('id', $allCourseIds)
                ->latest('updated_at')
                ->get()
            : collect();

        $allTopics = $courses->flatMap(function (Course $c) {
            return $c->topics->map(function (SyllabusTopic $t) use ($c) {
                $t->setRelation('course', $c);

                return $t;
            });
        })->values();

        $totalTopics = $allTopics->count();
        $masteredTopics = $allTopics->where('status', SyllabusTopic::STATUS_MASTERED)->count();
        $pendingTopics = $allTopics->where('status', '!=', SyllabusTopic::STATUS_MASTERED)->values();

        // Prioritize High-priority unmastered lessons first for Today's Target
        $priorityOrder = ['high' => 0, 'medium' => 1, 'low' => 2];
        $todayTargets = $pendingTopics
            ->sortBy(fn (SyllabusTopic $t) => ($priorityOrder[$t->priority] ?? 3) * 1000 + $t->order_index)
            ->take($targetLessonCount)
            ->values();

        // Quiz accuracy & Weak Topics from PracticeAttempt
        $topicIds = $allTopics->pluck('id');
        $attempts = $topicIds->isNotEmpty()
            ? PracticeAttempt::whereIn('topic_id', $topicIds)->get(['topic_id', 'is_correct', 'created_at'])
            : collect();

        $totalAttempts = $attempts->count();
        $correctAttempts = $attempts->where('is_correct', true)->count();
        $quizAccuracy = $totalAttempts > 0 ? (int) round(($correctAttempts / $totalAttempts) * 100) : 0;

        $weakTopics = $attempts
            ->groupBy('topic_id')
            ->map(function ($group, $tid) use ($allTopics) {
                $total = $group->count();
                $correct = $group->where('is_correct', true)->count();
                $acc = $total > 0 ? (int) round(($correct / $total) * 100) : 0;
                $topic = $allTopics->firstWhere('id', (int) $tid);

                return $topic ? [
                    'topic' => $topic,
                    'accuracy' => $acc,
                    'attempts' => $total,
                ] : null;
            })
            ->filter(fn ($row) => $row !== null && $row['accuracy'] < 65)
            ->sortBy('accuracy')
            ->take(4)
            ->values();

        // Simple activity streak based on recent practice attempts or updated topics
        $activeDates = $attempts
            ->map(fn ($a) => $a->created_at?->toDateString())
            ->merge(
                $allTopics
                    ->where('status', SyllabusTopic::STATUS_MASTERED)
                    ->map(fn ($t) => $t->updated_at?->toDateString())
            )
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        $streakDays = 0;
        $cursor = now()->toDateString();
        foreach ($activeDates as $date) {
            if ($date === $cursor || ($streakDays === 0 && $date === now()->subDay()->toDateString())) {
                $streakDays++;
                $cursor = \Illuminate\Support\Carbon::parse($date)->subDay()->toDateString();
            } else {
                break;
            }
        }

        $readinessPercent = $totalTopics > 0
            ? (int) round((($masteredTopics / $totalTopics) * 70) + (($quizAccuracy / 100) * 30))
            : 0;

        $estDaysLeft = $pendingTopics->count() > 0
            ? (int) ceil($pendingTopics->count() / max(1, $targetLessonCount))
            : 0;

        $primaryTarget = $todayTargets->first();
        $firstCourse = $primaryTarget?->course ?? $courses->first();

        // Proactive coaching message
        if ($courses->isEmpty()) {
            $headline = 'Pick your first course or notebook to activate your daily plan.';
            $actionLabel = 'Explore Courses →';
            $actionUrl = route('courses.explore');
            $tone = 'info';
        } elseif ($weakTopics->isNotEmpty()) {
            $topWeak = $weakTopics->first();
            $wtCourse = $topWeak['topic']->course;
            $headline = 'Weak spot spotted: "' . $topWeak['topic']->topic_title . '" (' . $topWeak['accuracy'] . '% accuracy). Revise it before moving ahead.';
            $actionLabel = 'Revise Weak Topic →';
            $actionUrl = ($wtCourse && $wtCourse->is_official)
                ? route('courses.learn', ['course' => $topWeak['topic']->course_id, 'topic' => $topWeak['topic']->id])
                : route('study.show', $topWeak['topic']->course_id);
            $tone = 'warn';
        } elseif ($primaryTarget) {
            $ptCourse = $primaryTarget->course;
            $headline = 'Today’s focus: complete ' . $todayTargets->count() . ' high-impact ' . ($todayTargets->count() === 1 ? 'lesson' : 'lessons') . ' (~' . $dailyMinutes . ' min) to stay on track.';
            $actionLabel = 'Start Today’s Target →';
            $actionUrl = ($ptCourse && $ptCourse->is_official)
                ? route('courses.learn', ['course' => $primaryTarget->course_id, 'topic' => $primaryTarget->id])
                : route('study.show', $primaryTarget->course_id);
            $tone = 'brand';
        } else {
            $headline = 'All lessons completed! Take a quick quiz revision or unlock your completion certificate.';
            $actionLabel = 'View My Courses →';
            $actionUrl = route('my-courses.index');
            $tone = 'success';
        }

        $courseBreakdown = $courses->map(function (Course $c) {
            $total = $c->topics->count();
            $done = $c->topics->where('status', SyllabusTopic::STATUS_MASTERED)->count();

            return [
                'course' => $c,
                'total' => $total,
                'done' => $done,
                'percent' => $total > 0 ? (int) round(($done / $total) * 100) : 0,
                'next_topic' => $c->topics->firstWhere('status', '!=', SyllabusTopic::STATUS_MASTERED),
            ];
        })->values();

        return [
            'profile' => $profile,
            'daily_minutes' => $dailyMinutes,
            'target_lesson_count' => $targetLessonCount,
            'total_courses' => $courses->count(),
            'total_topics' => $totalTopics,
            'mastered_topics' => $masteredTopics,
            'pending_count' => $pendingTopics->count(),
            'quiz_accuracy' => $quizAccuracy,
            'total_attempts' => $totalAttempts,
            'streak_days' => $streakDays,
            'readiness_percent' => $readinessPercent,
            'est_days_left' => $estDaysLeft,
            'headline' => $headline,
            'tone' => $tone,
            'action_label' => $actionLabel,
            'action_url' => $actionUrl,
            'today_targets' => $todayTargets,
            'weak_topics' => $weakTopics,
            'course_breakdown' => $courseBreakdown,
            'first_course' => $firstCourse,
        ];
    }
}
/* END: MentorEngine */
