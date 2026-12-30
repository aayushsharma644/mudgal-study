{{-- START: courses/learn.blade.php - Option B Warm Editorial Classroom (Reactive studioWorkspace getters, Warm Ivory/Indigo/Amber mood, Exam-Cracker Soul) --}}
@extends('layouts.app-course', ['classroomMode' => true, 'courseTitle' => $course->title, 'backUrl' => route('courses.show', $course)])

@section('title', 'Classroom — ' . $course->title)

@section('content')
<div class="lc-shell lc-shell--editorial"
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

    {{-- Mobile Backdrop for Left Curriculum Drawer --}}
    <div x-show="sidebarOpen" x-cloak class="lc-backdrop lg:hidden" @click="sidebarOpen = false"></div>

    {{-- LEFT COLLAPSIBLE CURRICULUM DRAWER (Laracasts + Khan Academy style) --}}
    <aside class="lc-sidebar" :class="sidebarOpen ? 'is-open' : 'is-closed'" aria-label="Course curriculum">
        <div class="lc-sidebar__head">
            <div class="min-w-0">
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#4255FF]">Curriculum</p>
                <p class="text-xs font-extrabold truncate">{{ $course->title }}</p>
            </div>
            <button type="button" class="lc-icon-btn" @click="sidebarOpen = false" title="Collapse curriculum" aria-label="Collapse curriculum">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
            </button>
        </div>

        <div class="lc-sidebar__scroll">
            @foreach ($groupedUnits as $unitName => $unitTopics)
                <div class="lc-module" x-data="{ open: true }">
                    <button type="button" class="lc-module__head" @click="open = !open">
                        <span class="text-xs font-extrabold leading-snug text-left min-w-0">{{ $unitName }}</span>
                        <span class="flex items-center gap-1.5 shrink-0">
                            <span class="text-[11px] font-semibold opacity-60">({{ $unitTopics->count() }})</span>
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" :class="open ? 'rotate-180' : ''" class="transition-transform opacity-65"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        </span>
                    </button>

                    <div x-show="open">
                        @foreach ($unitTopics as $item)
                            <button type="button"
                                    class="lc-lesson"
                                    :class="topic && topic.id === {{ $item->id }} ? 'is-active' : ''"
                                    @click="selectTopic({{ $item->id }}); lessonStep = 'notes'; if (window.innerWidth < 1024) sidebarOpen = false;">
                                <span class="lc-lesson__icon" :class="isTopicMastered({{ $item->id }}) ? 'is-done' : (topic && topic.id === {{ $item->id }} ? 'is-active' : '')">
                                    <template x-if="isTopicMastered({{ $item->id }})">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    </template>
                                    <template x-if="!isTopicMastered({{ $item->id }})">
                                        @if ($item->video_url)
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4"></polygon></svg>
                                        @else
                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                        @endif
                                    </template>
                                </span>
                                <span class="lc-lesson__body">
                                    <span class="lc-lesson__title">{{ $item->topic_title }}</span>
                                    <span class="lc-lesson__meta">
                                        @if ($item->video_url) Video @else Notes @endif
                                        @if ($item->duration_minutes) · {{ $item->duration_minutes }}m @endif
                                    </span>
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        {{-- PINNED BOTTOM COURSE PROGRESS FOOTER (Laracasts Series Progress pattern) --}}
        <div class="lc-sidebar__foot">
            <div class="flex items-center justify-between text-xs font-bold mb-1.5">
                <span class="opacity-75">Course Progress</span>
                <span class="text-[#4255FF]" x-text="masteryPercent + '%'"></span>
            </div>
            <div class="nb-course-progress mb-1.5">
                <div class="nb-course-progress__fill" :style="'width: ' + masteryPercent + '%'"></div>
            </div>
            <div class="flex items-center justify-between gap-2 text-[11px] opacity-70">
                <span x-text="masteredCount + ' / ' + totalTopics + ' lessons done'"></span>
                @if ($masteryPercent >= 100)
                    <a href="{{ route('courses.certificate', $course) }}" class="font-bold text-[#4255FF] hover:underline">Certificate →</a>
                @endif
            </div>
        </div>
    </aside>

    {{-- MAIN CLASSROOM STAGE --}}
    <main class="lc-main">
        {{-- Floating Toggle Button when Left Sidebar is Collapsed --}}
        <button x-show="!sidebarOpen"
                x-cloak
                type="button"
                class="lc-reopen-btn"
                @click="sidebarOpen = true"
                title="Show course curriculum">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
            <span>Curriculum</span>
        </button>

        {{-- FULL-WIDTH DARK VIDEO THEATER STAGE --}}
        <div class="lc-theater">
            <div class="lc-theater__frame">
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
        </div>

        {{-- CLEAN ACTION BAR (Zero duplicate tab buttons!) --}}
        <div class="lc-action-bar">
            <button type="button"
                    class="nb-btn nb-btn--sm rounded-full shrink-0"
                    :disabled="!prevTopicId"
                    @click="prevTopicId && (lessonStep = 'notes', selectTopic(prevTopicId))">
                ← Prev
            </button>

            <div class="flex items-center gap-3">
                <span class="hidden sm:inline text-xs font-semibold opacity-65"
                      x-text="currentTopicIndex >= 0 ? ('Lesson ' + (currentTopicIndex + 1) + ' of ' + orderedTopicIds.length) : ''"></span>
                <button type="button"
                        class="nb-btn nb-btn--primary nb-btn--sm rounded-full px-5"
                        @click="completeAndNext()">
                    <span x-text="nextTopicId ? '✓ Mark Complete & Next →' : '✓ Finish Course'"></span>
                </button>
            </div>

            <button type="button"
                    class="nb-btn nb-btn--sm rounded-full shrink-0"
                    :disabled="!nextTopicId"
                    @click="nextTopicId && (lessonStep = 'notes', selectTopic(nextTopicId))">
                Next →
            </button>
        </div>

        {{-- 2-COLUMN CLEAN READING AREA (Left: Lesson Title & Meta | Right: Tabbed Content) --}}
        <div class="lc-content-grid">
            {{-- Left Column: Lesson Title, Metadata & Instructor --}}
            <div class="lc-meta-col space-y-4">
                <div class="space-y-1.5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#4255FF]" x-text="topic ? topic.unit_name : ''"></p>
                    <h1 class="text-xl sm:text-2xl font-extrabold leading-tight" x-text="topic ? topic.topic_title : 'Select a lesson'"></h1>
                </div>

                <div class="lc-meta-table">
                    <div class="lc-meta-row">
                        <span class="opacity-65">Lesson</span>
                        <span class="font-bold" x-text="(currentTopicIndex + 1) + ' of ' + orderedTopicIds.length"></span>
                    </div>
                    <div class="lc-meta-row">
                        <span class="opacity-65">Duration</span>
                        <span class="font-bold" x-text="topic && topic.duration_minutes ? topic.duration_minutes + ' min' : 'Self-paced'"></span>
                    </div>
                    <div class="lc-meta-row">
                        <span class="opacity-65">Level</span>
                        <span class="font-bold">{{ $course->level ?? 'Intermediate' }}</span>
                    </div>
                    <div class="lc-meta-row">
                        <span class="opacity-65">Instructor</span>
                        <span class="font-bold">{{ $course->user?->name ?? 'Mudgal Faculty' }}</span>
                    </div>
                </div>

                <div class="lc-teacher-tip">
                    <p class="lc-teacher-tip__label">Exam-Cracker Tip</p>
                    <p class="text-xs leading-relaxed opacity-85">
                        Watch the concept first, then switch to <strong>Notes &amp; Map</strong> for the 10-mark answer structure, and test yourself with <strong>Flashcards</strong> before moving on.
                    </p>
                </div>

                <div class="nb-overview-card p-3.5 space-y-1">
                    <p class="text-[11px] font-bold uppercase tracking-wide opacity-65">Your Status</p>
                    <p class="text-xs font-extrabold" x-text="topic && isTopicMastered(topic.id) ? 'Completed ✓' : (topic && isTopicInProgress(topic.id) ? 'In Progress' : 'Not started yet')"></p>
                </div>
            </div>

            {{-- Right Column: Compact Underline Tabs & Lesson Materials --}}
            <div class="lc-tabs-col min-w-0 space-y-3">
                <div class="cr-tabs" role="tablist" aria-label="Classroom lesson tabs">
                    <button type="button" class="cr-tab" :class="lessonStep === 'notes' ? 'is-active' : ''" @click="lessonStep = 'notes'">Notes &amp; Map</button>
                    <button type="button" class="cr-tab" :class="lessonStep === 'resources' ? 'is-active' : ''" @click="lessonStep = 'resources'">PDF &amp; Books</button>
                    <button type="button" class="cr-tab" :class="lessonStep === 'flashcards' ? 'is-active' : ''" @click="lessonStep = 'flashcards'">Flashcards</button>
                    <button type="button" class="cr-tab" :class="lessonStep === 'doubt' ? 'is-active' : ''" @click="lessonStep = 'doubt'">Ask AI Doubt</button>
                </div>

                <div x-show="loadingTopic" x-cloak class="nb-empty py-8">Loading lesson notes…</div>
                <div x-show="!loadingTopic && errorNotice" x-cloak class="nb-alert nb-alert--error" x-text="errorNotice"></div>

                {{-- Tab 1: Notes & Visual Concept Map --}}
                <div x-show="!loadingTopic && lessonStep === 'notes'" class="nb-overview-card space-y-3 p-4 sm:p-5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold uppercase tracking-wide opacity-65">Lesson Summary &amp; Concept Map</span>
                        <button type="button" class="nb-btn nb-btn--sm rounded-full" @click="regenerateLesson()" :disabled="regenerating || !topic">
                            <span x-show="!regenerating">Refresh Notes</span>
                            <span x-show="regenerating" x-cloak>Refreshing…</span>
                        </button>
                    </div>
                    <div x-show="topic && topic.mermaid_diagram" x-cloak class="nb-mermaid-box my-0 p-3">
                        <div x-ref="mermaidCanvas"></div>
                    </div>
                    <article class="nb-markdown nb-md-rendered" x-html="renderedLessonHtml"></article>
                    <div x-show="!renderedLessonHtml" x-cloak class="nb-empty">Select any lesson from the Curriculum drawer to load notes.</div>
                </div>

                {{-- Tab 2: PDF Notes & Recommended Textbooks --}}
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

                {{-- Tab 4: Inline AI Doubt Solver (With Quick Starter Prompts!) --}}
                <div x-show="!loadingTopic && lessonStep === 'doubt'" x-cloak class="nb-overview-card space-y-4 p-5">
                    <div class="space-y-1">
                        <p class="text-sm font-extrabold">Ask Your AI Professor About This Lesson</p>
                        <p class="text-xs opacity-70">Instant Hinglish/English explanations grounded in this exact topic.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" class="nb-btn nb-btn--sm rounded-full text-xs" @click="doubtInput = 'Explain this topic in simple Hinglish with a real-life example'; askDoubt()">Simple Hinglish me samjhao</button>
                        <button type="button" class="nb-btn nb-btn--sm rounded-full text-xs" @click="doubtInput = 'Write a full 10-mark university exam answer with headings and diagram points'; askDoubt()">10-mark answer format</button>
                        <button type="button" class="nb-btn nb-btn--sm rounded-full text-xs" @click="doubtInput = 'Give me 3 most likely exam questions from this topic'; askDoubt()">Likely exam questions</button>
                    </div>
                    <form class="flex flex-wrap gap-2" @submit.prevent="askDoubt()">
                        <input type="text" x-model="doubtInput" placeholder="Or type your own doubt here…" class="nb-input flex-1 min-w-[200px]">
                        <button type="submit" class="nb-btn nb-btn--primary nb-btn--sm rounded-full px-5" :disabled="askingDoubt || !topic">
                            <span x-show="!askingDoubt">Ask Professor →</span>
                            <span x-show="askingDoubt" x-cloak>Thinking…</span>
                        </button>
                    </form>
                    <template x-if="doubtResponse">
                        <div class="p-4 rounded-xl bg-[#EEF0FF] text-[#2E3856] text-sm leading-relaxed" x-text="typeof doubtResponse === 'string' ? doubtResponse : (doubtResponse.answer || JSON.stringify(doubtResponse))"></div>
                    </template>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
{{-- END: courses/learn.blade.php --}}
