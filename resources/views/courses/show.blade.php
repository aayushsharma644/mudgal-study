{{-- START: courses/show.blade.php - Dedicated Traditional Course Details & Curriculum Landing Page (Udemy/Coursera/PW style, Light + Dark Mode) --}}
@extends(auth()->check() ? 'layouts.app-notebook' : 'layouts.public', auth()->check() ? ['switcherCourses' => $switcherCourses, 'hideSidebar' => true] : [])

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

<main class="nb-dash space-y-6"
      x-data="{
          previewOpen: false,
          previewTitle: '',
          previewEmbed: '',
          previewSummary: '',
          openPreview(title, embed, summary) {
              this.previewTitle = title;
              this.previewEmbed = embed;
              this.previewSummary = summary;
              this.previewOpen = true;
          },
          closePreview() {
              this.previewOpen = false;
              this.previewEmbed = '';
          },
          highlightEnroll() {
              const card = document.getElementById('course-enroll-card');
              if (card) {
                  card.scrollIntoView({ behavior: 'smooth', block: 'center' });
                  card.classList.add('ring-2', 'ring-[#4255FF]');
                  window.setTimeout(() => card.classList.remove('ring-2', 'ring-[#4255FF]'), 1400);
              }
          }
      }"
      @keydown.escape.window="closePreview()">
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
                                @php
                                    $canOpen = $isOwner || $isEnrolled;
                                    $isFirstPreview = $loop->parent->first && $loop->first;
                                    $previewSnippet = \Illuminate\Support\Str::limit(strip_tags(preg_replace('/[#*_`>|]+/', ' ', (string) $lesson->lesson_content)), 260);
                                @endphp
                                @if ($canOpen)
                                    <a href="{{ route('courses.learn', ['course' => $course, 'topic' => $lesson->id]) }}" class="nb-lesson-row no-underline">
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
                                        <span class="nb-badge shrink-0">Watch →</span>
                                    </a>
                                @elseif ($isFirstPreview)
                                    <button type="button"
                                            class="nb-lesson-row w-full text-left"
                                            @click="openPreview(@js($lesson->topic_title), @js($lesson->youtube_embed_url ?? ''), @js($previewSnippet))">
                                        <span class="nb-status-circle is-progress">
                                            <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4"></polygon></svg>
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-semibold">{{ $lesson->topic_title }}</p>
                                            <p class="text-[11px] opacity-65">
                                                @if ($lesson->video_url) Video lecture @else Lesson notes @endif
                                                @if ($lesson->duration_minutes) · {{ $lesson->duration_minutes }} min @endif
                                            </p>
                                        </div>
                                        <span class="nb-badge shrink-0">▶ Free Preview</span>
                                    </button>
                                @else
                                    <button type="button"
                                            class="nb-lesson-row w-full text-left opacity-80 hover:opacity-100"
                                            @click="highlightEnroll()">
                                        <span class="nb-status-circle">
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-semibold">{{ $lesson->topic_title }}</p>
                                            <p class="text-[11px] opacity-65">
                                                @if ($lesson->video_url) Video lecture @else Lesson notes @endif
                                                @if ($lesson->notes_pdf_path) · PDF Notes @endif
                                                @if ($lesson->duration_minutes) · {{ $lesson->duration_minutes }} min @endif
                                            </p>
                                        </div>
                                        <span class="nb-badge nb-badge--muted shrink-0">Enroll to unlock</span>
                                    </button>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="nb-empty">No lessons added to this course yet.</div>
                @endforelse
            </section>

            {{-- Recommended Textbooks & Study Resources --}}
            @if (! empty($course->recommended_books))
                <section class="nb-overview-card space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="text-base sm:text-lg font-extrabold">Recommended Textbooks &amp; References</h2>
                            <p class="text-xs opacity-70">Standard books &amp; exact chapters aligned with this course syllabus.</p>
                        </div>
                        <span class="nb-badge">{{ count($course->recommended_books) }} books</span>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($course->recommended_books as $book)
                            <div class="p-3.5 rounded-xl border border-[#E2E7F0] space-y-1">
                                <p class="text-sm font-extrabold leading-snug">{{ $book['title'] }}</p>
                                <p class="text-xs font-semibold text-[#4255FF]">{{ $book['author'] }}</p>
                                <p class="text-xs opacity-75 leading-relaxed">{{ $book['chapters'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        {{-- RIGHT COLUMN: Sticky Enrollment / Continue Card --}}
        <aside class="cr-detail-aside space-y-4">
            <div id="course-enroll-card" class="nb-overview-card space-y-4 transition">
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

    {{-- In-Page Free Preview Modal (Lesson 1) --}}
    <div x-show="previewOpen" x-cloak class="nb-modal-backdrop" @click.self="closePreview()">
        <div class="nb-modal max-w-3xl w-full space-y-4" role="dialog" aria-modal="true" aria-labelledby="preview-modal-title">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <span class="nb-badge mb-1 inline-flex">Free Preview · Lesson 1</span>
                    <h2 id="preview-modal-title" class="text-lg font-extrabold leading-snug" x-text="previewTitle"></h2>
                </div>
                <button type="button" class="nb-btn nb-btn--sm rounded-full shrink-0" @click="closePreview()">Close</button>
            </div>

            <template x-if="previewEmbed">
                <div class="aspect-video w-full overflow-hidden rounded-xl border border-[#E2E7F0] bg-[#18191C]">
                    <iframe :src="previewEmbed"
                            class="w-full h-full border-0"
                            title="Free preview lecture"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen></iframe>
                </div>
            </template>

            <template x-if="previewSummary">
                <p class="text-sm opacity-80 leading-relaxed" x-text="previewSummary"></p>
            </template>

            <div class="flex flex-wrap items-center justify-end gap-2 pt-3 border-t border-[#EDF0F7]">
                <button type="button" class="nb-btn nb-btn--sm rounded-full" @click="closePreview()">Keep Browsing</button>
                @auth
                    <form method="POST" action="{{ route('courses.enroll', $course) }}">
                        @csrf
                        <button type="submit" class="nb-btn nb-btn--primary nb-btn--sm rounded-full px-5">Enroll Free to Unlock All Lessons →</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nb-btn nb-btn--primary nb-btn--sm rounded-full px-5">Sign in &amp; Enroll Free →</a>
                @endauth
            </div>
        </div>
    </div>
</main>

@guest
    @include('partials.site-footer')
@endguest
@endsection
{{-- END: courses/show.blade.php --}}
