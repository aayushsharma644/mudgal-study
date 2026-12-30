{{-- START: courses/show.blade.php - Dedicated Traditional Course Details & Curriculum Landing Page (Udemy/Coursera/PW style, Light + Dark Mode) --}}
@extends(auth()->check() ? 'layouts.app-notebook' : 'layouts.public', auth()->check() ? ['switcherCourses' => $switcherCourses] : [])

@section('title', $course->title . ' — Mudgal-Study')

@section('content')
@guest
    @include('partials.site-header')
@endguest

@php
    $hours = intdiv($totalMinutes, 60);
    $mins = $totalMinutes % 60;
    $durationLabel = $hours > 0 ? ($hours . 'h ' . ($mins > 0 ? $mins . 'm' : '')) : ($totalMinutes > 0 ? $totalMinutes . ' min' : 'Self-paced');
    $moduleCount = max(1, $groupedUnits->count());
@endphp

<main class="nb-dash space-y-6">
    @if (session('status'))
        <div class="nb-alert nb-alert--success">{{ session('status') }}</div>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
        <div class="flex items-center gap-2 opacity-75">
            <a href="{{ route('courses.explore') }}" class="hover:underline">Explore Courses</a>
            <span>/</span>
            <span class="font-semibold truncate max-w-[240px]">{{ $course->title }}</span>
        </div>
        @auth
            <a href="{{ route('my-courses.index') }}" class="nb-btn nb-btn--sm rounded-full">My Courses</a>
        @endauth
    </div>

    <div class="cr-detail-grid">
        {{-- LEFT COLUMN: Course Hero + Weightage + Strategy + Expandable Curriculum --}}
        <div class="space-y-5 min-w-0">
            <section class="cr-hero space-y-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="nb-badge">{{ $course->is_official ? 'Official Course' : 'Community Course' }}</span>
                    <span class="nb-badge nb-badge--muted">{{ $course->goal_type_label }}</span>
                    <span class="nb-badge nb-badge--muted">{{ $course->level ?? 'Beginner' }}</span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold leading-tight">{{ $course->title }}</h1>

                <p class="text-sm sm:text-base opacity-80 leading-relaxed max-w-2xl">
                    {{ $course->description ?: 'Structured syllabus-aligned course combining curated video lectures, Hinglish notes, visual Mermaid concept maps, practice quizzes, and a built-in AI Notebook Tutor.' }}
                </p>

                <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs font-semibold opacity-80 pt-1">
                    <span>Instructor: <strong>{{ $course->user?->name ?? 'Mudgal Faculty' }}</strong></span>
                    <span>{{ $groupedUnits->count() }} Modules · {{ $totalTopics }} Lessons</span>
                    <span>{{ $durationLabel }}</span>
                    <span>{{ (int) $course->enrollments_count }} enrolled</span>
                </div>
            </section>

            @if ($strategy !== '')
                <section class="nb-overview-card space-y-1.5">
                    <p class="text-[11px] font-bold uppercase tracking-wide opacity-65">Exam Strategy</p>
                    <p class="text-sm opacity-85 leading-relaxed">{{ $strategy }}</p>
                </section>
            @endif

            {{-- Unified Modules + Weightage + ALL Topics Expanded by Default (Zero Repeat) --}}
            <section class="space-y-4">
                <div class="rounded-2xl border px-5 py-4 text-center space-y-1" style="background-color: var(--nb-brand-soft, #EEF0FF); border-color: var(--nb-border-strong, #CFD8F2);">
                    <h2 class="text-lg sm:text-xl font-extrabold">Syllabus, Unit Weightage &amp; Topics</h2>
                    <p class="text-xs sm:text-sm opacity-75">{{ $groupedUnits->count() }} modules · {{ $totalTopics }} lessons · {{ $durationLabel }}</p>
                </div>

                @forelse ($groupedUnits as $unitName => $unitTopics)
                    @php
                        $unitIdx = $loop->index;
                        $unitWeight = $weights[$unitIdx] ?? null;
                        $unitPct = is_array($unitWeight) ? max(5, min(100, (int) ($unitWeight['percentage'] ?? 0))) : null;
                        $unitNote = is_array($unitWeight) ? trim((string) ($unitWeight['notes'] ?? '')) : '';
                    @endphp
                    <div class="nb-module-card" x-data="{ open: true }">
                        <button type="button"
                                class="nb-module-card__head w-full text-left cursor-pointer border-0 flex-col items-stretch gap-2"
                                @click="open = !open"
                                :aria-expanded="open.toString()">
                            <div class="flex items-center justify-between gap-3 w-full">
                                <div class="min-w-0">
                                    <p class="text-[11px] font-bold uppercase tracking-wide text-[#4255FF]">Module {{ $loop->iteration }}</p>
                                    <h3 class="text-sm sm:text-base font-extrabold">{{ $unitName }}</h3>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    @if ($unitPct !== null)
                                        <span class="nb-badge">{{ $unitPct }}% weight</span>
                                    @endif
                                    <span class="nb-badge nb-badge--muted">{{ $unitTopics->count() }} {{ $unitTopics->count() === 1 ? 'topic' : 'topics' }}</span>
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" :class="open ? 'rotate-180' : ''" class="transition-transform"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                </div>
                            </div>

                            @if ($unitPct !== null)
                                <div class="w-full space-y-1">
                                    <div class="nb-weight-bar">
                                        <div class="nb-weight-bar__fill" style="width: {{ $unitPct }}%"></div>
                                    </div>
                                    @if ($unitNote !== '')
                                        <p class="text-[11px] opacity-70">{{ $unitNote }}</p>
                                    @endif
                                </div>
                            @endif
                        </button>

                        <div x-show="open">
                            @foreach ($unitTopics as $lesson)
                                @php $canOpen = $isOwner || $isEnrolled; @endphp
                                @if ($canOpen)
                                    <a href="{{ route('courses.learn', ['course' => $course, 'topic' => $lesson->id]) }}" class="nb-lesson-row no-underline">
                                @else
                                    <div class="nb-lesson-row cursor-default">
                                @endif
                                    <span class="nb-status-circle {{ $lesson->status === 'mastered' ? 'is-done' : ($lesson->status === 'in_progress' ? 'is-progress' : '') }}">
                                        {{ $lesson->status === 'mastered' ? '✓' : $loop->iteration }}
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-semibold">{{ $lesson->topic_title }}</p>
                                        <p class="text-[11px] opacity-65">
                                            @if ($lesson->video_url) Video lecture @else Lesson notes @endif
                                            @if ($lesson->notes_pdf_path) · PDF Notes @endif
                                            @if ($lesson->duration_minutes) · {{ $lesson->duration_minutes }} min @endif
                                        </p>
                                    </div>
                                    <span class="nb-badge nb-badge--{{ $lesson->priority }} shrink-0">{{ ucfirst($lesson->priority) }}</span>
                                @if ($canOpen)
                                    </a>
                                @else
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="nb-empty">No lessons added to this course yet.</div>
                @endforelse
            </section>
        </div>

        {{-- RIGHT COLUMN: Sticky Enrollment / Continue Card --}}
        <aside class="cr-detail-aside space-y-4">
            <div class="nb-overview-card space-y-4">
                <div class="flex items-baseline justify-between gap-2">
                    <span class="text-2xl font-extrabold">{{ $course->price_inr > 0 ? '₹' . number_format($course->price_inr) : 'Free' }}</span>
                    <span class="nb-badge nb-badge--muted">{{ $course->level ?? 'Beginner' }}</span>
                </div>

                @if ($isEnrolled || $isOwner)
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="opacity-75">{{ $masteredCount }} / {{ $totalTopics }} lessons done</span>
                            <span class="font-bold text-[#4255FF]">{{ $progressPercent }}%</span>
                        </div>
                        <div class="nb-course-progress">
                            <div class="nb-course-progress__fill" style="width: {{ $progressPercent }}%"></div>
                        </div>
                    </div>

                    <a href="{{ route('courses.learn', $course) }}" class="nb-btn nb-btn--primary w-full rounded-full">
                        {{ $progressPercent > 0 ? 'Continue Classroom →' : 'Start Learning →' }}
                    </a>
                    <a href="{{ route('study.show', $course) }}" class="nb-btn w-full rounded-full">
                        Open AI Notebook Studio
                    </a>
                    @if ($progressPercent >= 100)
                        <a href="{{ route('courses.certificate', $course) }}" class="nb-btn w-full rounded-full">
                            View Certificate
                        </a>
                    @endif
                @else
                    @auth
                        <form method="POST" action="{{ route('courses.enroll', $course) }}">
                            @csrf
                            <button type="submit" class="nb-btn nb-btn--primary w-full rounded-full">
                                Enroll Free &amp; Start →
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="nb-btn nb-btn--primary w-full rounded-full">
                            Sign in to Enroll →
                        </a>
                    @endauth
                @endif

                <div class="pt-3 border-t border-[#E2E7F0] space-y-2 text-xs opacity-80">
                    <p class="font-bold uppercase tracking-wide text-[11px] opacity-70">This course includes</p>
                    <p>• {{ $totalTopics }} structured lessons across {{ $moduleCount }} modules</p>
                    <p>• Curated 16:9 YouTube video lectures</p>
                    <p>• Hinglish/English notes &amp; visual concept maps</p>
                    <p>• Practice MCQs, flashcards &amp; AI doubt tutor</p>
                    <p>• Printable completion certificate at 100%</p>
                </div>
            </div>
        </aside>
    </div>
</main>

@guest
    @include('partials.site-footer')
@endguest
@endsection
{{-- END: courses/show.blade.php --}}
