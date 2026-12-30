{{-- START: courses/learn.blade.php - Option B Warm Editorial Classroom (Reactive Navigation, Cohesive Cream/Indigo Palette, Exam-Cracker Tip & Prompt Chips) --}}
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
         orderedTopicIds: @js($topics->pluck('id')->map(fn ($id) => (int) $id)->values()),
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

    {{-- LEFT COLLAPSIBLE CURRICULUM DRAWER --}}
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
                                    :class="topic && Number(topic.id) === {{ $item->id }} ? 'is-active' : ''"
                                    @click="selectTopic({{ $item->id }}); lessonStep = 'notes'; if (window.innerWidth < 1024) sidebarOpen = false;">
                                <span class="lc-lesson__icon" :class="isTopicMastered({{ $item->id }}) ? 'is-done' : (topic && Number(topic.id) === {{ $item->id }} ? 'is-active' : '')">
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

        {{-- PINNED BOTTOM COURSE PROGRESS FOOTER --}}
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

    {{-- MAIN WARM EDITORIAL CLASSROOM STAGE --}}
    <main class="lc-main">
        <button x-show="!sidebarOpen"
                x-cloak
                type="button"
                class="lc-reopen-btn"
                @click="sidebarOpen = true"
                title="Show course curriculum">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
            <span>Curriculum</span>
        </button>

        {{-- WARM EDITORIAL VIDEO STAGE (Cohesive soft cream-indigo backdrop, zero harsh black slab) --}}
        <div class="lc-theater lc-theater--editorial">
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

        {{-- CLEAN, NON-DUPLICATED ACTION BAR: Prev | Lesson X of Y + Mark Complete & Next | Next --}}
        <div class="lc-action-bar">
            <button type="button"
                    class="nb-btn nb-btn--sm rounded-full shrink-0"
                    :disabled="!prevTopicId"
                    @click="prevTopicId && (lessonStep = 'notes', selectTopic(prevTopicId))">
                ← Prev
            </button>

            <div class="flex flex-wrap items-center justify-center gap-2.5">
                <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#EEF0FF] text-[#2F3EC2]"
                      x-text="'Lesson ' + (currentTopicIndex >= 0 ? currentTopicIndex + 1 : 1) + ' of ' + orderedTopicIds.length"></span>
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

        {{-- 2-COLUMN EDITORIAL READING AREA --}}
        <div class="lc-content-grid">
            {{-- Left Column: Lesson Title + Compact Meta + Exam Focus Tip --}}
            <div class="lc-meta-col space-y-4">
                <div class="space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="lc-editorial-pill">Exam Ready</span>
                        <span class="text-[11px] font-bold opacity-65" x-text="topic ? (topic.status === 'mastered' ? 'Completed ✓' : (topic.status === 'in_progress' ? 'In Progress' : 'Up Next')) : ''"></span>
                    </div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#4255FF]" x-text="topic ? topic.unit_name : ''"></p>
                    <h1 class="text-xl sm:text-2xl font-extrabold leading-snug" x-text="topic ? topic.topic_title : 'Select a lesson'"></h1>
                </div>

                <div class="lc-meta-table">
                    <div class="lc-meta-row">
                        <span class="opacity-65">Lesson</span>
                        <span class="font-bold" x-text="(currentTopicIndex >= 0 ? currentTopicIndex + 1 : 1) + ' of ' + orderedTopicIds.length"></span>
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

                {{-- Warm Editorial Study Tip Card (Human touch & exam focus) --}}
                <div class="lc-tip-card space-y-1.5">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#B45309]">Study Coach Tip</p>
                    <p class="text-xs leading-relaxed opacity-85">
                        Draw the concept diagram once on paper after watching. In 10-mark university answers, a neat labeled diagram easily adds <strong>2–3 bonus marks</strong>.
                    </p>
                </div>
            </div>

            {{-- Right Column: Compact Underline Tabs & Rich Content --}}
            <div class="lc-tabs-col min-w-0 space-y-3">
                <div class="cr-tabs" role="tablist" aria-label="Classroom lesson tabs">
                    <button type="button" class="cr-tab" :class="lessonStep === 'notes' ? 'is-active' : ''" @click="lessonStep = 'notes'">Notes &amp; Map</button>
                    <button type="button" class="cr-tab" :class="lessonStep === 'quiz' ? 'is-active' : ''" @click="lessonStep = 'quiz'">Quiz / DPP</button>
                    <button type="button" class="cr-tab" :class="lessonStep === 'flashcards' ? 'is-active' : ''" @click="lessonStep = 'flashcards'">Flashcards</button>
                    <button type="button" class="cr-tab" :class="lessonStep === 'resources' ? 'is-active' : ''" @click="lessonStep = 'resources'">PDF &amp; Books</button>
                    <button type="button" class="cr-tab" :class="lessonStep === 'doubt' ? 'is-active' : ''" @click="lessonStep = 'doubt'">Ask AI Doubt</button>
                </div>

                <div x-show="loadingTopic" x-cloak class="nb-empty py-8">Loading lesson notes…</div>
                <div x-show="!loadingTopic && errorNotice" x-cloak class="nb-alert nb-alert--error" x-text="errorNotice"></div>

                {{-- Tab 1: Rich Editorial Notes & Mermaid Concept Map --}}
                <div x-show="!loadingTopic && lessonStep === 'notes'" class="lc-editorial-card space-y-3 p-5 sm:p-6">
                    <div class="flex items-center justify-between gap-2 pb-2 border-b border-[#E8E2D5]">
                        <span class="text-xs font-extrabold uppercase tracking-wider opacity-70">Revision Notes &amp; Concept Map</span>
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
                        <div class="lc-editorial-card flex flex-wrap items-center justify-between gap-2 p-5">
                            <div>
                                <p class="text-sm font-bold">Teacher PDF Notes</p>
                                <p class="text-xs opacity-70">Official downloadable notes attached to this lesson.</p>
                            </div>
                            <a :href="topic.notes_pdf_url" target="_blank" rel="noopener noreferrer" class="nb-btn nb-btn--primary nb-btn--sm rounded-full">Open PDF ↗</a>
                        </div>
                    </template>

                    <div class="lc-editorial-card space-y-3 p-5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-sm font-extrabold">Recommended Textbooks &amp; Chapters</p>
                            <span class="nb-badge">{{ count($course->recommended_books) }} books</span>
                        </div>
                        <div class="grid gap-2.5 sm:grid-cols-2">
                            @foreach ($course->recommended_books as $book)
                                <div class="p-3.5 rounded-xl border border-[#E6DFD1] bg-white/70 space-y-0.5">
                                    <p class="text-xs font-extrabold">{{ $book['title'] }}</p>
                                    <p class="text-[11px] font-semibold text-[#4255FF]">{{ $book['author'] }}</p>
                                    <p class="text-[11px] opacity-75">{{ $book['chapters'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Tab: Practice Quiz / DPP --}}
                <div x-show="!loadingTopic && lessonStep === 'quiz'" x-cloak class="lc-editorial-card space-y-4 p-5 sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-[#E8E2D5]">
                        <div>
                            <p class="text-sm font-extrabold">Practice Quiz (DPP)</p>
                            <p class="text-xs opacity-70">Test your understanding of this lesson with exam-level MCQs.</p>
                        </div>
                        <button type="button" class="nb-btn nb-btn--primary nb-btn--sm rounded-full px-4" @click="loadQuizQuestion()" :disabled="quizLoading || !topic">
                            <span x-show="!quizLoading" x-text="quizQuestion ? 'Next Question →' : 'Start Quiz →'"></span>
                            <span x-show="quizLoading" x-cloak>Generating…</span>
                        </button>
                    </div>

                    <template x-if="!quizQuestion && !quizLoading">
                        <div class="text-center py-6 space-y-2">
                            <p class="text-sm font-bold">Ready to test yourself?</p>
                            <p class="text-xs opacity-70">Click <strong>Start Quiz →</strong> to get an exam-pattern MCQ with instant explanation.</p>
                        </div>
                    </template>

                    <template x-if="quizQuestion">
                        <div class="space-y-3">
                            <p class="text-sm font-extrabold leading-relaxed" x-text="quizQuestion.question"></p>
                            <div class="space-y-2">
                                <template x-for="(opt, idx) in (quizQuestion.options || [])" :key="idx">
                                    <button type="button"
                                            class="lc-quiz-opt"
                                            :class="quizSelected === opt ? (quizCorrect === true ? 'is-correct' : (quizCorrect === false ? 'is-wrong' : 'is-selected')) : ''"
                                            :disabled="quizSubmitting"
                                            @click="submitQuizOption(opt)">
                                        <span class="lc-quiz-opt__key" x-text="String.fromCharCode(65 + idx)"></span>
                                        <span class="text-left flex-1" x-text="opt"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </template>

                    <template x-if="quizFeedback">
                        <div class="p-4 rounded-xl text-sm leading-relaxed border"
                             :class="quizCorrect ? 'bg-[#ECFDF5] border-[#A7F3D0] text-[#065F46]' : 'bg-[#FFFBEB] border-[#FDE68A] text-[#92400E]'">
                            <p class="font-extrabold text-xs uppercase tracking-wide mb-1" x-text="quizCorrect ? 'Correct ✓' : 'Explanation'"></p>
                            <div class="nb-md-rendered" x-html="renderMdText(quizFeedback)"></div>
                        </div>
                    </template>
                </div>

                {{-- Tab 3: Interactive Click-to-Flip Flashcards Deck --}}
                <div x-show="!loadingTopic && lessonStep === 'flashcards'" x-cloak class="lc-editorial-card space-y-4 p-5 sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-[#E8E2D5]">
                        <div>
                            <p class="text-sm font-extrabold">Active Recall Flashcards</p>
                            <p class="text-xs opacity-70" x-text="flashcards.length > 0 ? ('Card ' + (currentCardIdx + 1) + ' of ' + flashcards.length + ' · ' + knownCardCount + ' mastered') : 'Click any card to flip between question & answer.'"></p>
                        </div>
                        <button type="button" class="nb-btn nb-btn--primary nb-btn--sm rounded-full px-4" @click="generateFlashcards()" :disabled="loadingFlashcards || !topic">
                            <span x-show="!loadingFlashcards" x-text="flashcards.length > 0 ? 'Regenerate Deck' : 'Generate Flashcards'"></span>
                            <span x-show="loadingFlashcards" x-cloak>Creating…</span>
                        </button>
                    </div>

                    <template x-if="flashcards.length > 0">
                        <div class="space-y-4">
                            <button type="button"
                                    class="lc-flip-card"
                                    :class="cardFlipped ? 'is-flipped' : ''"
                                    @click="cardFlipped = !cardFlipped">
                                <span class="text-[10px] font-extrabold uppercase tracking-wider opacity-60"
                                      x-text="cardFlipped ? 'Answer — click to flip back' : 'Question — click to reveal answer'"></span>
                                <span class="text-base sm:text-lg font-extrabold leading-relaxed max-w-xl"
                                      x-text="cardFlipped ? (flashcards[currentCardIdx]?.back || flashcards[currentCardIdx]?.answer) : (flashcards[currentCardIdx]?.front || flashcards[currentCardIdx]?.question)"></span>
                            </button>

                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <button type="button" class="nb-btn nb-btn--sm rounded-full" @click="prevCard()">← Prev</button>
                                <div class="flex items-center gap-2">
                                    <button type="button" class="nb-btn nb-btn--sm rounded-full" @click="rateCard(false)">Review Again</button>
                                    <button type="button" class="nb-btn nb-btn--primary nb-btn--sm rounded-full px-4" @click="rateCard(true)">Got It ✓</button>
                                </div>
                                <button type="button" class="nb-btn nb-btn--sm rounded-full" @click="nextCard()">Next →</button>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Tab 4: Multi-Turn Formatted AI Doubt Chat Thread --}}
                <div x-show="!loadingTopic && lessonStep === 'doubt'" x-cloak class="lc-editorial-card space-y-4 p-5 sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-[#E8E2D5]">
                        <div class="space-y-0.5">
                            <p class="text-sm font-extrabold">AI Professor Doubt Chat</p>
                            <p class="text-xs opacity-70">Follow-up thread saved for this lesson in {{ $profile?->preferred_language ?? 'Hinglish' }}.</p>
                        </div>
                        <button x-show="doubtMessages.length > 0" x-cloak type="button" class="nb-btn nb-btn--sm rounded-full" @click="clearDoubtThread()">Clear</button>
                    </div>

                    {{-- Quick Starter Prompt Chips --}}
                    <div class="flex flex-wrap gap-2">
                        <button type="button"
                                class="lc-prompt-chip"
                                @click="doubtInput = 'Explain this topic in very simple Hinglish with a real-life example.'; askDoubt()">
                            Simple Hinglish example
                        </button>
                        <button type="button"
                                class="lc-prompt-chip"
                                @click="doubtInput = 'Give me a full-marks 10-mark university exam answer format with headings and key points.'; askDoubt()">
                            10-mark answer format
                        </button>
                        <button type="button"
                                class="lc-prompt-chip"
                                @click="doubtInput = 'What are the most common mistakes students make in this topic during exams?'; askDoubt()">
                            Common exam traps
                        </button>
                    </div>

                    {{-- Formatted Conversation Thread --}}
                    <div x-show="doubtMessages.length > 0" x-cloak class="space-y-3 max-h-[380px] overflow-y-auto pr-1">
                        <template x-for="(m, i) in doubtMessages" :key="i">
                            <div class="lc-doubt-msg" :class="m.role === 'user' ? 'is-user' : 'is-ai'">
                                <template x-if="m.role === 'user'">
                                    <p class="text-sm font-semibold" x-text="m.text"></p>
                                </template>
                                <template x-if="m.role !== 'user'">
                                    <div class="nb-md-rendered text-sm" x-html="renderMdText(m.text)"></div>
                                </template>
                            </div>
                        </template>
                        <div x-show="askingDoubt" x-cloak class="lc-doubt-msg is-ai opacity-75 text-sm">
                            Thinking in {{ $profile?->preferred_language ?? 'Hinglish' }}…
                        </div>
                    </div>

                    <form class="flex flex-wrap gap-2" @submit.prevent="askDoubt()">
                        <input type="text" x-model="doubtInput" placeholder="Ask a doubt or follow-up question…" class="nb-input flex-1 min-w-[200px]">
                        <button type="submit" class="nb-btn nb-btn--primary nb-btn--sm rounded-full px-5" :disabled="askingDoubt || !topic">
                            <span x-show="!askingDoubt">Ask AI →</span>
                            <span x-show="askingDoubt" x-cloak>Thinking…</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection
{{-- END: courses/learn.blade.php --}}
