{{-- START: courses/learn.blade.php - Dedicated Traditional Classroom Video Player (Big 16:9 Player + Right Curriculum Sidebar + AI Notebook Link) --}}
@extends('layouts.app-notebook', ['switcherCourses' => $switcherCourses, 'activeCourseId' => $course->id, 'hideSidebar' => true])

@section('title', 'Classroom — ' . $course->title)

@section('content')
<div class="cr-classroom"
     x-data="studioWorkspace({
         courseId: {{ $course->id }},
         csrfToken: '{{ csrf_token() }}',
         preferredLanguage: @js($profile?->preferred_language ?? 'Hinglish'),
         learningStyle: @js($profile?->learning_style ?? 'visual_diagrams'),
         initialTopicId: {{ $activeTopic?->id ?? 'null' }},
         initialMastery: {{ $masteryPercent }},
         masteredCount: {{ $masteredCount }},
         totalTopics: {{ $totalTopics }},
         weightageBreakdown: @js($weights),
         topicStatuses: @js($topics->pluck('status', 'id')),
         orderedTopicIds: @js($topics->pluck('id')->values()),
         routes: {
             topicLoad: '{{ route('workspace.topic.load', [$course, '__TOPIC__']) }}',
             topicRegenerate: '{{ route('workspace.topic.regenerate', [$course, '__TOPIC__']) }}',
             topicStatus: '{{ route('workspace.topic.status', [$course, '__TOPIC__']) }}',
             topicDoubt: '{{ route('workspace.topic.doubt', [$course, '__TOPIC__']) }}',
             topicFlashcards: '{{ route('workspace.topic.flashcards', [$course, '__TOPIC__']) }}',
             studyPlan: '{{ route('workspace.study-plan', $course) }}',
             updatePreferences: '{{ route('profile.preferences.update') }}',
         },
     })">

    {{-- MAIN CLASSROOM STAGE: 16:9 Video + Action Bar + Tabs --}}
    <section class="cr-stage">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2 min-w-0 text-xs opacity-75">
                <a href="{{ route('courses.show', $course) }}" class="hover:underline shrink-0">← Course Overview</a>
                <span>/</span>
                <span class="truncate font-semibold">{{ $course->title }}</span>
            </div>
            <a href="{{ route('study.show', $course) }}" class="nb-btn nb-btn--sm rounded-full shrink-0">
                Open in AI Notebook →
            </a>
        </div>

        {{-- 16:9 VIDEO PLAYER --}}
        <div class="cr-video-shell">
            <template x-if="topic && topic.youtube_embed_url">
                <iframe :src="topic.youtube_embed_url"
                        class="w-full h-full border-0"
                        title="Course video lecture"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
            </template>

            <template x-if="!topic || !topic.youtube_embed_url">
                <div class="cr-video-empty">
                    <p class="text-xs font-bold uppercase tracking-wider opacity-70">No video attached to this lesson yet</p>
                    <h2 class="text-lg font-extrabold max-w-md" x-text="topic ? topic.topic_title : '{{ $course->title }}'"></h2>
                    <div class="flex flex-wrap items-center justify-center gap-2 pt-1">
                        <template x-if="topic">
                            <a :href="'https://www.youtube.com/results?search_query=' + encodeURIComponent(topic.topic_title + ' ' + @js($course->title) + ' lecture')"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="nb-btn nb-btn--primary nb-btn--sm rounded-full">
                                Search Lecture on YouTube ↗
                            </a>
                        </template>
                        <button type="button" class="nb-btn nb-btn--sm rounded-full" @click="lessonStep = 'notes'">Read Lesson Notes</button>
                    </div>
                </div>
            </template>
        </div>

        {{-- LESSON HEADER + STICKY CONTROLS --}}
        <div class="cr-lesson-bar">
            <div class="min-w-0 flex-1">
                <p class="text-[11px] font-bold uppercase tracking-wide opacity-65 truncate" x-text="topic ? topic.unit_name : ''"></p>
                <h1 class="text-lg sm:text-xl font-extrabold leading-snug" x-text="topic ? topic.topic_title : 'Select a lesson'"></h1>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <button type="button" class="nb-btn nb-btn--sm rounded-full" :disabled="!prevTopicId" @click="prevTopicId && (lessonStep = 'notes', selectTopic(prevTopicId))">← Prev</button>
                <button type="button" class="nb-btn nb-btn--primary nb-btn--sm rounded-full px-4" @click="completeAndNext()">
                    <span x-text="nextTopicId ? 'Complete & Next →' : 'Finish Course ✓'"></span>
                </button>
            </div>
        </div>

        {{-- TABBED CONTENT: Notes & Map | PDF & Books | Flashcards | Ask AI --}}
        <div class="nb-step-strip" role="tablist" aria-label="Classroom lesson tabs">
            <button type="button" class="nb-step-btn" :class="lessonStep === 'notes' ? 'is-active' : ''" @click="lessonStep = 'notes'">Notes &amp; Map</button>
            <button type="button" class="nb-step-btn" :class="lessonStep === 'resources' ? 'is-active' : ''" @click="lessonStep = 'resources'">PDF &amp; Books</button>
            <button type="button" class="nb-step-btn" :class="lessonStep === 'flashcards' ? 'is-active' : ''" @click="lessonStep = 'flashcards'">Flashcards</button>
            <button type="button" class="nb-step-btn" :class="lessonStep === 'doubt' ? 'is-active' : ''" @click="lessonStep = 'doubt'">Ask AI Doubt</button>
        </div>

        <div x-show="loadingTopic" x-cloak class="nb-empty py-8">Loading lesson notes…</div>
        <div x-show="!loadingTopic && errorNotice" x-cloak class="nb-alert nb-alert--error" x-text="errorNotice"></div>

        {{-- Tab 1: Notes & Visual Concept Map --}}
        <div x-show="!loadingTopic && lessonStep === 'notes'" class="nb-overview-card space-y-4">
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-bold uppercase tracking-wide opacity-65">Lesson Summary &amp; Diagram</span>
                <button type="button" class="nb-btn nb-btn--sm rounded-full" @click="regenerateLesson()" :disabled="regenerating || !topic">
                    <span x-show="!regenerating">Refresh Notes</span>
                    <span x-show="regenerating" x-cloak>Refreshing…</span>
                </button>
            </div>
            <div x-show="topic && topic.mermaid_diagram" x-cloak class="nb-mermaid-box">
                <div x-ref="mermaidCanvas"></div>
            </div>
            <article class="nb-markdown nb-md-rendered" x-html="renderedLessonHtml"></article>
            <div x-show="!renderedLessonHtml" x-cloak class="nb-empty">Click any lesson in the curriculum panel to load notes.</div>
        </div>

        {{-- Tab 2: PDF Notes & Recommended Links --}}
        <div x-show="!loadingTopic && lessonStep === 'resources'" x-cloak class="space-y-3">
            <template x-if="topic && topic.notes_pdf_url">
                <div class="nb-overview-card flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="text-sm font-bold">Teacher PDF Notes</p>
                        <p class="text-xs opacity-70">Official downloadable notes attached to this lesson.</p>
                    </div>
                    <a :href="topic.notes_pdf_url" target="_blank" rel="noopener noreferrer" class="nb-btn nb-btn--primary nb-btn--sm rounded-full">Open PDF ↗</a>
                </div>
            </template>
            <div class="nb-overview-card space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="text-sm font-extrabold">Recommended Textbooks &amp; Chapters</p>
                    <span class="nb-badge">{{ count($course->recommended_books) }} books</span>
                </div>
                <div class="grid gap-2.5 sm:grid-cols-2">
                    @foreach ($course->recommended_books as $book)
                        <div class="p-3 rounded-xl border border-[#E2E7F0] space-y-0.5">
                            <p class="text-xs font-extrabold">{{ $book['title'] }}</p>
                            <p class="text-[11px] font-semibold text-[#4255FF]">{{ $book['author'] }}</p>
                            <p class="text-[11px] opacity-75">{{ $book['chapters'] }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="pt-1">
                    <a href="{{ route('study.show', $course) }}" class="nb-btn nb-btn--sm rounded-full inline-flex">Open Full Books &amp; Videos in AI Studio →</a>
                </div>
            </div>
        </div>

        {{-- Tab 3: Flashcards --}}
        <div x-show="!loadingTopic && lessonStep === 'flashcards'" x-cloak class="space-y-3">
            <button type="button" class="nb-btn nb-btn--primary nb-btn--sm rounded-full" @click="generateFlashcards()" :disabled="loadingFlashcards || !topic">
                <span x-show="!loadingFlashcards">Generate Flashcards</span>
                <span x-show="loadingFlashcards" x-cloak>Creating…</span>
            </button>
            <div class="grid sm:grid-cols-2 gap-2.5">
                <template x-for="(card, idx) in flashcards" :key="idx">
                    <div class="nb-overview-card">
                        <p class="text-xs font-bold text-[#4255FF]" x-text="card.front || card.question"></p>
                        <p class="text-xs opacity-80 mt-1.5" x-text="card.back || card.answer"></p>
                    </div>
                </template>
            </div>
        </div>

        {{-- Tab 4: Inline AI Doubt Solver --}}
        <div x-show="!loadingTopic && lessonStep === 'doubt'" x-cloak class="nb-overview-card space-y-3">
            <p class="text-sm font-bold">Ask Your AI Professor About This Lesson</p>
            <form class="flex flex-wrap gap-2" @submit.prevent="askDoubt()">
                <input type="text" x-model="doubtInput" placeholder="e.g., Explain this step in simple Hinglish…" class="nb-input flex-1 min-w-[200px]">
                <button type="submit" class="nb-btn nb-btn--primary nb-btn--sm rounded-full px-4" :disabled="askingDoubt || !topic">
                    <span x-show="!askingDoubt">Ask</span>
                    <span x-show="askingDoubt" x-cloak>Thinking…</span>
                </button>
            </form>
            <template x-if="doubtResponse">
                <div class="p-3 rounded-xl bg-[#EEF0FF] text-[#2E3856] text-sm leading-relaxed" x-text="typeof doubtResponse === 'string' ? doubtResponse : (doubtResponse.answer || JSON.stringify(doubtResponse))"></div>
            </template>
        </div>
    </section>

    {{-- RIGHT CURRICULUM SIDEBAR --}}
    <aside class="cr-curriculum">
        <div class="nb-pane__head">
            <div>
                <h2 class="nb-pane__title">Course Content</h2>
                <p class="text-[11px] opacity-70" x-text="masteredCount + ' / ' + totalTopics + ' completed · ' + masteryPercent + '%'"></p>
            </div>
            @if ($masteryPercent >= 100)
                <a href="{{ route('courses.certificate', $course) }}" class="nb-btn nb-btn--primary nb-btn--sm rounded-full">Certificate</a>
            @endif
        </div>

        <div class="px-4 pt-3 pb-2">
            <div class="nb-course-progress">
                <div class="nb-course-progress__fill" :style="'width: ' + masteryPercent + '%'"></div>
            </div>
        </div>

        <div class="nb-pane__body space-y-3 pt-2">
            @foreach ($groupedUnits as $unitName => $unitTopics)
                <div class="nb-module-card" x-data="{ open: true }">
                    <button type="button" class="nb-module-card__head w-full text-left cursor-pointer border-0" @click="open = !open">
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wide opacity-65">Module {{ $loop->iteration }}</p>
                            <p class="text-xs font-extrabold truncate">{{ $unitName }}</p>
                        </div>
                        <span class="nb-badge nb-badge--muted shrink-0">{{ $unitTopics->count() }}</span>
                    </button>
                    <div x-show="open">
                        @foreach ($unitTopics as $item)
                            <button type="button"
                                    class="nb-lesson-row"
                                    :class="topic && topic.id === {{ $item->id }} ? 'is-active' : ''"
                                    @click="selectTopic({{ $item->id }}); lessonStep = 'notes'">
                                <span class="nb-status-circle"
                                      :class="isTopicMastered({{ $item->id }}) ? 'is-done' : (isTopicInProgress({{ $item->id }}) ? 'is-progress' : '')"
                                      x-text="isTopicMastered({{ $item->id }}) ? '✓' : '{{ $loop->iteration }}'"></span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-semibold truncate">{{ $item->topic_title }}</p>
                                    <p class="text-[10px] opacity-65">
                                        @if ($item->video_url) Video @else Notes @endif
                                        @if ($item->duration_minutes) · {{ $item->duration_minutes }}m @endif
                                    </p>
                                </div>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </aside>
</div>
@endsection
{{-- END: courses/learn.blade.php --}}
