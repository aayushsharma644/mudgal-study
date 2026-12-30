{{-- START: mentor/index.blade.php - Proactive AI Mentor Coaching Hub (Light + Dark Mode, DB-backed, Zero Slow Wait) --}}
@extends('layouts.app-notebook', ['switcherCourses' => $switcherCourses])

@section('title', 'AI Mentor — Mudgal-Study')

@section('content')
<main class="nb-dash space-y-6">
    @if (session('status'))
        <div class="nb-alert nb-alert--success">{{ session('status') }}</div>
    @endif

    <div class="nb-dash__head">
        <div>
            <h1 class="nb-dash__title">AI Mentor</h1>
            <p class="nb-dash__sub">Your daily study coach — tracks readiness, spots weak topics, and sets clear targets from your courses.</p>
        </div>
        <a href="{{ $mentor['action_url'] }}" class="nb-btn nb-btn--primary rounded-full px-5">{{ $mentor['action_label'] }}</a>
    </div>

    {{-- Proactive Mentor Check-In Banner --}}
    <section class="cr-hero space-y-3">
        <div class="flex flex-wrap items-center gap-2">
            <span class="nb-badge">Daily Check-In</span>
            <span class="nb-badge nb-badge--muted">{{ $mentor['daily_minutes'] }} min/day</span>
            @if ($mentor['est_days_left'] > 0)
                <span class="nb-badge nb-badge--muted">~{{ $mentor['est_days_left'] }} days to finish</span>
            @endif
        </div>
        <h2 class="text-xl sm:text-2xl font-extrabold leading-snug">{{ $mentor['headline'] }}</h2>
        <div class="pt-1 flex flex-wrap items-center gap-2">
            <a href="{{ $mentor['action_url'] }}" class="nb-btn nb-btn--primary nb-btn--sm rounded-full px-4">{{ $mentor['action_label'] }}</a>
            <a href="{{ route('my-courses.index') }}" class="nb-btn nb-btn--sm rounded-full">My Courses</a>
            <a href="{{ route('courses.explore') }}" class="nb-btn nb-btn--sm rounded-full">Browse Official Courses</a>
        </div>
    </section>

    {{-- Live Readiness KPIs --}}
    <section class="nb-kpi-row">
        <div class="nb-kpi">
            <p class="nb-kpi__label">Exam Readiness</p>
            <p class="nb-kpi__value">{{ $mentor['readiness_percent'] }}%</p>
        </div>
        <div class="nb-kpi">
            <p class="nb-kpi__label">Study Streak</p>
            <p class="nb-kpi__value">{{ $mentor['streak_days'] }} {{ $mentor['streak_days'] === 1 ? 'day' : 'days' }}</p>
        </div>
        <div class="nb-kpi">
            <p class="nb-kpi__label">Lessons Done</p>
            <p class="nb-kpi__value">{{ $mentor['mastered_topics'] }}/{{ $mentor['total_topics'] }}</p>
        </div>
        <div class="nb-kpi">
            <p class="nb-kpi__label">Quiz Accuracy</p>
            <p class="nb-kpi__value">{{ $mentor['quiz_accuracy'] }}%</p>
        </div>
    </section>

    <div class="grid gap-5 lg:grid-cols-3">
        {{-- LEFT 2 COLS: Today's Mission + Weak Topics --}}
        <div class="lg:col-span-2 space-y-5 min-w-0">
            <section class="nb-overview-card space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-extrabold">Today’s Target Plan</h2>
                    <span class="nb-badge nb-badge--muted">{{ $mentor['today_targets']->count() }} {{ $mentor['today_targets']->count() === 1 ? 'lesson' : 'lessons' }} · ~{{ $mentor['daily_minutes'] }} min</span>
                </div>

                @if ($mentor['today_targets']->isEmpty())
                    <div class="nb-empty py-6">
                        <p class="font-bold">You’re all caught up!</p>
                        <p class="text-xs mt-1">Enroll in another official course or generate a new AI notebook to keep growing.</p>
                    </div>
                @else
                    <div class="nb-module-card">
                        @foreach ($mentor['today_targets'] as $t)
                            @php
                                $targetUrl = $t->course?->is_official
                                    ? route('courses.learn', ['course' => $t->course_id, 'topic' => $t->id])
                                    : route('study.show', $t->course_id);
                            @endphp
                            <a href="{{ $targetUrl }}" class="nb-lesson-row no-underline">
                                <span class="nb-status-circle is-progress">{{ $loop->iteration }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-bold truncate">{{ $t->topic_title }}</p>
                                    <p class="text-[11px] opacity-70 truncate">{{ $t->course?->title }} · {{ $t->course?->is_official ? 'Course' : 'Private Notebook' }}</p>
                                </div>
                                <span class="nb-badge nb-badge--{{ $t->priority }} shrink-0">{{ ucfirst($t->priority) }}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="nb-overview-card space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-extrabold">Weak Topics To Revise</h2>
                    <span class="nb-badge nb-badge--muted">&lt; 65% quiz score</span>
                </div>

                @if ($mentor['weak_topics']->isEmpty())
                    <p class="text-sm opacity-75">No weak topics flagged yet! Take lesson quizzes inside your Classroom to get personalized revision alerts.</p>
                @else
                    <div class="nb-module-card">
                        @foreach ($mentor['weak_topics'] as $row)
                            @php
                                $wt = $row['topic'];
                                $wtUrl = $wt->course?->is_official
                                    ? route('courses.learn', ['course' => $wt->course_id, 'topic' => $wt->id])
                                    : route('study.show', $wt->course_id);
                            @endphp
                            <a href="{{ $wtUrl }}" class="nb-lesson-row no-underline">
                                <span class="nb-status-circle" style="border-color: var(--nb-danger); color: var(--nb-danger);">!</span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-bold truncate">{{ $wt->topic_title }}</p>
                                    <p class="text-[11px] opacity-70 truncate">{{ $wt->course?->title }} · {{ $row['attempts'] }} attempts</p>
                                </div>
                                <span class="text-xs font-extrabold text-[#DC2626] shrink-0">{{ $row['accuracy'] }}%</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="nb-overview-card space-y-3">
                <h2 class="text-base font-extrabold">Course Progress Coach</h2>
                @if ($mentor['course_breakdown']->isEmpty())
                    <p class="text-sm opacity-75">No active courses or notebooks yet.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($mentor['course_breakdown'] as $cb)
                            <div class="space-y-1.5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <a href="{{ $cb['course']->is_official ? route('courses.learn', $cb['course']) : route('study.show', $cb['course']) }}" class="text-sm font-bold hover:text-[#4255FF] truncate">{{ $cb['course']->title }}</a>
                                    <span class="text-xs font-bold text-[#4255FF]">{{ $cb['done'] }}/{{ $cb['total'] }} · {{ $cb['percent'] }}%</span>
                                </div>
                                <div class="nb-course-progress">
                                    <div class="nb-course-progress__fill" style="width: {{ $cb['percent'] }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        {{-- RIGHT RAIL: Adjust Daily Pace --}}
        <aside class="space-y-4">
            <section class="nb-overview-card space-y-3">
                <h2 class="text-base font-extrabold">Daily Study Pace</h2>
                <p class="text-xs opacity-75 leading-relaxed">Change how much time you can study daily — your AI Mentor automatically updates today’s target and estimated finish days.</p>

                <form method="POST" action="{{ route('mentor.goal.update') }}" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    <div class="grid grid-cols-3 gap-2">
                        @foreach ([15, 30, 45, 60, 90, 120] as $mins)
                            <button type="submit"
                                    name="daily_study_minutes"
                                    value="{{ $mins }}"
                                    class="nb-btn nb-btn--sm rounded-full {{ $mentor['daily_minutes'] === $mins ? 'nb-btn--primary' : '' }}">
                                {{ $mins }}m
                            </button>
                        @endforeach
                    </div>
                </form>
            </section>

            <section class="nb-overview-card space-y-2">
                <h2 class="text-sm font-extrabold">Quick Mentor Tips</h2>
                <p class="text-xs opacity-75">• Start with <strong>High Priority</strong> lessons before Medium/Low.</p>
                <p class="text-xs opacity-75">• Take 1 short quiz right after each video lecture.</p>
                <p class="text-xs opacity-75">• Use <strong>AI Notebook Studio</strong> to upload your college PYQs &amp; notes.</p>
            </section>
        </aside>
    </div>
</main>
@endsection
{{-- END: mentor/index.blade.php --}}
