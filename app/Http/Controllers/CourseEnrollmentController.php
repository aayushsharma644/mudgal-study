<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\SyllabusTopic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/* START: CourseEnrollmentController - Enrollments, My Courses Dashboard, and Printable Completion Certificates */
class CourseEnrollmentController extends Controller
{
    /* START: index - Student's enrolled traditional courses with live progress bars */
    public function index(Request $request): View
    {
        $user = $request->user();

        $enrollments = CourseEnrollment::with([
            'course' => fn ($q) => $q->with('user:id,name')->withCount('topics'),
        ])
            ->where('user_id', $user->id)
            ->latest('enrolled_at')
            ->get()
            ->filter(fn ($e) => $e->course !== null)
            ->values();

        foreach ($enrollments as $enrollment) {
            $total = (int) $enrollment->course->topics_count;
            $mastered = $enrollment->course->topics()
                ->where('status', SyllabusTopic::STATUS_MASTERED)
                ->count();
            $enrollment->progress_percent = $total > 0 ? (int) round(($mastered / $total) * 100) : 0;
            $enrollment->mastered_count = $mastered;
        }

        return view('courses.my-courses', [
            'enrollments' => $enrollments,
            'switcherCourses' => $user->courses()->select('id', 'title', 'goal_type')->latest('updated_at')->limit(6)->get(),
        ]);
    }
    /* END: index */

    /* START: store - Enroll authenticated student into a published official course */
    public function store(Request $request, Course $course): RedirectResponse
    {
        abort_unless($course->isPublic() || $course->user_id === $request->user()->id, 403);

        CourseEnrollment::firstOrCreate(
            [
                'user_id' => $request->user()->id,
                'course_id' => $course->id,
            ],
            [
                'enrolled_at' => now(),
            ]
        );

        return redirect()
            ->route('courses.learn', $course)
            ->with('status', 'Enrolled in "' . $course->title . '"! Start Lesson 1 below.');
    }
    /* END: store */

    /* START: show - Dedicated Traditional Course Details & Curriculum Landing Page (Udemy/Coursera style) */
    public function show(Request $request, Course $course): View
    {
        $user = $request->user();
        $isOwner = $user && $course->user_id === $user->id;
        abort_unless($course->isPublic() || $isOwner, 403);

        $course->load(['user:id,name', 'topics' => fn ($q) => $q->orderBy('order_index')])
            ->loadCount(['topics', 'sources', 'enrollments']);

        $topics = $course->topics;
        $groupedUnits = $topics->groupBy('unit_name');
        $totalMinutes = (int) $topics->sum('duration_minutes');
        $totalTopics = $topics->count();
        $masteredCount = $topics->where('status', SyllabusTopic::STATUS_MASTERED)->count();
        $progressPercent = $totalTopics > 0 ? (int) round(($masteredCount / $totalTopics) * 100) : 0;
        $isEnrolled = $user ? CourseEnrollment::where('user_id', $user->id)->where('course_id', $course->id)->exists() : false;

        $summary = is_array($course->exam_pattern_summary) ? $course->exam_pattern_summary : [];
        $weights = is_array($summary['weightage_breakdown'] ?? null) ? $summary['weightage_breakdown'] : [];
        $strategy = trim((string) ($summary['study_strategy'] ?? ''));

        return view('courses.show', [
            'course' => $course,
            'topics' => $topics,
            'groupedUnits' => $groupedUnits,
            'totalMinutes' => $totalMinutes,
            'totalTopics' => $totalTopics,
            'masteredCount' => $masteredCount,
            'progressPercent' => $progressPercent,
            'isOwner' => $isOwner,
            'isEnrolled' => $isEnrolled,
            'weights' => $weights,
            'strategy' => $strategy,
            'switcherCourses' => $user ? $user->courses()->select('id', 'title', 'goal_type')->latest('updated_at')->limit(6)->get() : collect(),
        ]);
    }
    /* END: show */

    /* START: learn - Dedicated Full-Width Traditional Classroom Video Player (16:9 Player + Curriculum Sidebar + Notes/Quiz/AI Tabs) */
    public function learn(Request $request, Course $course): View|RedirectResponse
    {
        $user = $request->user();
        $isOwner = $course->user_id === $user->id;
        $isEnrolled = CourseEnrollment::where('user_id', $user->id)->where('course_id', $course->id)->exists();

        if (! $isOwner && ! $isEnrolled) {
            return redirect()
                ->route('courses.show', $course)
                ->with('status', 'Please enroll in this course first to start the Classroom Player.');
        }

        $course->load(['user:id,name', 'topics' => fn ($q) => $q->orderBy('order_index')]);
        $topics = $course->topics;
        $groupedUnits = $topics->groupBy('unit_name');
        $totalTopics = $topics->count();
        $masteredCount = $topics->where('status', SyllabusTopic::STATUS_MASTERED)->count();
        $masteryPercent = $totalTopics > 0 ? (int) round(($masteredCount / $totalTopics) * 100) : 0;

        $requestedTopicId = (int) $request->query('topic', 0);
        $activeTopic = $topics->firstWhere('id', $requestedTopicId)
            ?? $topics->firstWhere('status', '!=', SyllabusTopic::STATUS_MASTERED)
            ?? $topics->first();

        $profile = $user->learningProfile;
        $summary = is_array($course->exam_pattern_summary) ? $course->exam_pattern_summary : [];
        $weights = is_array($summary['weightage_breakdown'] ?? null) ? $summary['weightage_breakdown'] : [];

        return view('courses.learn', [
            'course' => $course,
            'topics' => $topics,
            'groupedUnits' => $groupedUnits,
            'activeTopic' => $activeTopic,
            'totalTopics' => $totalTopics,
            'masteredCount' => $masteredCount,
            'masteryPercent' => $masteryPercent,
            'weights' => $weights,
            'profile' => $profile,
            'switcherCourses' => $user->courses()->select('id', 'title', 'goal_type')->latest('updated_at')->limit(6)->get(),
        ]);
    }
    /* END: learn */

    /* START: certificate - Printable course completion certificate once lessons are mastered */
    public function certificate(Request $request, Course $course): View
    {
        $user = $request->user();
        $isOwner = $course->user_id === $user->id;
        $enrollment = CourseEnrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        abort_unless($isOwner || $enrollment !== null, 403);

        $total = $course->topics()->count();
        $mastered = $course->topics()->where('status', SyllabusTopic::STATUS_MASTERED)->count();
        $percent = $total > 0 ? (int) round(($mastered / $total) * 100) : 0;

        if ($enrollment && $percent >= 100 && $enrollment->completed_at === null) {
            $enrollment->update(['completed_at' => now()]);
        }

        return view('courses.certificate', [
            'course' => $course->load('user:id,name'),
            'user' => $user,
            'totalTopics' => $total,
            'masteredTopics' => $mastered,
            'percent' => $percent,
            'issuedAt' => $enrollment?->completed_at ?? now(),
            'certificateId' => 'MS-' . strtoupper(substr(md5($user->id . '-' . $course->id), 0, 8)),
            'switcherCourses' => $user->courses()->select('id', 'title', 'goal_type')->latest('updated_at')->limit(6)->get(),
        ]);
    }
    /* END: certificate */
}
/* END: CourseEnrollmentController */
