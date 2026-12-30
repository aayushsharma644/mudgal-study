{{-- START: courses/my-courses.blade.php - Enrolled Traditional Courses Dashboard (Light + Dark Mode compatible) --}}
@extends('layouts.app-notebook', ['switcherCourses' => $switcherCourses])

@section('title', 'My Courses — Mudgal-Study')

@section('content')
<main class="nb-dash space-y-6">
    @if (session('status'))
        <div class="nb-alert nb-alert--success">{{ session('status') }}</div>
    @endif

    <div class="nb-dash__head">
        <div>
            <h1 class="nb-dash__title">My Enrolled Courses</h1>
            <p class="nb-dash__sub">Structured teacher-led courses with video lectures, PDF notes, quizzes, and completion certificates.</p>
        </div>
        <a href="{{ route('courses.explore') }}" class="nb-btn nb-btn--primary rounded-full px-4">Browse Official Courses →</a>
    </div>

    @if ($enrollments->isEmpty())
        <div class="nb-overview-card text-center py-12 space-y-3">
            <p class="text-base font-extrabold">No enrolled courses yet</p>
            <p class="text-sm opacity-75 max-w-md mx-auto">Browse teacher-published courses on Explore Courses, enroll for free, and follow structured modules with video lectures and AI notes.</p>
            <div class="pt-1">
                <a href="{{ route('courses.explore') }}" class="nb-btn nb-btn--primary rounded-full px-5">Explore Official Courses →</a>
            </div>
        </div>
    @else
        <section class="nb-notebook-grid">
            @foreach ($enrollments as $en)
                @php $course = $en->course; @endphp
                <article class="nb-card space-y-4">
                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="nb-badge">{{ $course->is_official ? 'Official Course' : $course->goal_type_label }}</span>
                            <span class="nb-badge nb-badge--muted">{{ $course->level ?? 'Beginner' }}</span>
                        </div>
                        <h2 class="text-base font-extrabold leading-snug">{{ $course->title }}</h2>
                        <p class="text-xs opacity-70">by <strong>{{ $course->user?->name ?? 'Faculty' }}</strong></p>

                        <div class="space-y-1.5 pt-1">
                            <div class="flex items-center justify-between text-xs">
                                <span class="opacity-75">{{ $en->mastered_count }} / {{ (int) $course->topics_count }} lessons</span>
                                <span class="font-bold text-[#4255FF]">{{ $en->progress_percent }}%</span>
                            </div>
                            <div class="nb-course-progress">
                                <div class="nb-course-progress__fill" style="width: {{ $en->progress_percent }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-[#E2E7F0]">
                        <a href="{{ route('courses.learn', $course) }}" class="nb-btn nb-btn--primary nb-btn--sm rounded-full flex-1">
                            {{ $en->progress_percent > 0 ? 'Resume Classroom →' : 'Start Classroom →' }}
                        </a>
                        <a href="{{ route('study.show', $course) }}" class="nb-btn nb-btn--sm rounded-full">AI Studio</a>
                        @if ($en->progress_percent >= 100)
                            <a href="{{ route('courses.certificate', $course) }}" class="nb-btn nb-btn--sm rounded-full">Certificate</a>
                        @endif
                    </div>
                </article>
            @endforeach
        </section>
    @endif
</main>
@endsection
{{-- END: courses/my-courses.blade.php --}}
