{{-- START: study/workspace.blade.php - True 3-Pane Gemini Notebook Studio (Light + Dark Toggle, DB-Persisted Chat & Artifacts, Indian Languages, Collapsible Sources) --}}
@extends('layouts.app-notebook', ['switcherCourses' => $courses, 'activeCourseId' => $course->id, 'hideSidebar' => true])

@section('title', $course->title . ' — Mudgal-Study Studio')

@section('content')
@php
    $sourcePayload = $sources->map(fn ($s) => [
        'id' => $s->id,
        'type' => $s->type,
        'type_label' => $s->type_label,
        'title' => $s->title,
        'source_url' => $s->source_url,
        'has_file' => ! empty($s->file_path),
        'has_text' => ! empty($s->content_text),
        'is_active' => (bool) $s->is_active,
        'created_at' => $s->created_at?->diffForHumans(),
    ])->values();

    $artifactPayload = ($studioArtifacts ?? collect())->map(fn ($a) => [
        'id' => $a->id,
        'tool_key' => $a->tool_key,
        'title' => $a->title,
        'content' => $a->content,
        'source_count' => (int) $a->source_count,
        'is_unread' => (bool) $a->is_unread,
        'created_at_human' => $a->created_at?->diffForHumans(null, true) . ' ago',
    ])->values();

    $chatPayload = ($chatMessages ?? collect())->map(fn ($m) => [
        'id' => $m->id,
        'role' => $m->role,
        'text' => $m->content,
        'citations' => is_array($m->citations) ? $m->citations : [],
        'thoughts' => (string) ($m->thoughts ?? ''),
        'feedback' => $m->feedback,
        'created_at' => $m->created_at?->format('g:i A'),
        'showThoughts' => false,
    ])->values();

    $summary = is_array($course->exam_pattern_summary) ? $course->exam_pattern_summary : [];
    $strategy = trim((string) ($summary['study_strategy'] ?? ''));
    $weights = is_array($summary['weightage_breakdown'] ?? null) ? $summary['weightage_breakdown'] : [];
    $highPriorityTopics = $topics->where('priority', 'high')->take(6);
@endphp

<div x-data="notebookSources({
    courseId: {{ $course->id }},
    sources: @js($sourcePayload),
    artifacts: @js($artifactPayload),
    chatMessages: @js($chatPayload),
})">
    {{-- Mobile 3-Pane Tabs --}}
    <div class="nb-mobile-tabs" role="tablist" aria-label="Workspace panes">
        <button type="button" class="nb-mobile-tab" :class="mobilePane === 'sources' ? 'is-active' : ''" @click="mobilePane = 'sources'">
            Sources (<span x-text="activeSourceCount"></span>)
        </button>
        <button type="button" class="nb-mobile-tab" :class="mobilePane === 'chat' ? 'is-active' : ''" @click="mobilePane = 'chat'">
            Chat
        </button>
        <button type="button" class="nb-mobile-tab" :class="mobilePane === 'studio' ? 'is-active' : ''" @click="mobilePane = 'studio'">
            Studio
        </button>
    </div>

    <div class="nb-workspace"
         :class="leftCollapsed ? 'is-left-collapsed' : ''"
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

        {{-- PANE 1: LEFT — Collapsible Sources | Roadmap (Twin Pills, Search, Select All) --}}
        <aside class="nb-pane" :class="mobilePane !== 'sources' ? 'is-mobile-hidden' : ''">
            <template x-if="leftCollapsed">
                <div class="flex flex-col items-center py-3 gap-3">
                    <button type="button" class="nb-pane-collapse-btn" @click="leftCollapsed = false" title="Expand Sources" aria-label="Expand Sources">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"></rect><line x1="9" y1="3" x2="9" y2="21"></line></svg>
                    </button>
                </div>
            </template>

            <div x-show="!leftCollapsed" class="flex flex-col min-h-0 flex-1">
                <div class="nb-pane__head">
                    <div class="nb-mode-tabs" role="tablist" aria-label="Left pane view">
                        <button type="button" class="nb-mode-tab" :class="leftTab === 'sources' ? 'is-active' : ''" @click="leftTab = 'sources'">
                            Sources
                        </button>
                        <button type="button" class="nb-mode-tab" :class="leftTab === 'roadmap' ? 'is-active' : ''" @click="leftTab = 'roadmap'">
                            Roadmap
                        </button>
                    </div>
                    <button type="button" class="nb-pane-collapse-btn hidden lg:grid" @click="leftCollapsed = true" title="Collapse Sources" aria-label="Collapse Sources">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"></rect><line x1="9" y1="3" x2="9" y2="21"></line></svg>
                    </button>
                </div>

                <div class="nb-pane__body space-y-3">
                    {{-- Tab 1: Gemini Notebook Sources --}}
                    <div x-show="leftTab === 'sources'" class="space-y-3">
                        <div class="nb-twin-pills">
                            <button type="button" class="nb-pill-action" @click="addOpen = true">
                                <span>+ Add sources</span>
                            </button>
                            <button type="button" class="nb-pill-action" @click="openStaticTool('notes')">
                                <span>+ Create note</span>
                            </button>
                        </div>

                        <input type="search" x-model="sourceSearch" placeholder="Search sources…" class="nb-input py-1.5 text-xs rounded-full">

                        <div x-show="sources.length > 0" class="flex items-center justify-between px-1">
                            <span class="text-[11px] font-semibold text-[#7A849E]" x-text="activeSourceCount + ' of ' + sources.length + ' selected'"></span>
                            <label class="inline-flex items-center gap-1.5 text-[11px] font-semibold cursor-pointer">
                                <span>Select all</span>
                                <input type="checkbox" class="nb-source-row__check mt-0" :checked="allSourcesSelected" @change="toggleAllSources()">
                            </label>
                        </div>

                        <div class="space-y-1.5">
                            <template x-if="filteredSources.length === 0">
                                <div class="nb-empty">
                                    <p class="font-semibold mb-1">No matching sources</p>
                                    <p>Upload PDFs, PYQs, notes, images, or YouTube links.</p>
                                    <button type="button" class="nb-btn nb-btn--primary nb-btn--sm rounded-full mt-3" @click="addOpen = true">+ Add Source</button>
                                </div>
                            </template>

                            <template x-for="src in filteredSources" :key="src.id">
                                <div class="nb-source-row" :class="src.is_active ? 'is-active' : ''">
                                    <input type="checkbox"
                                           class="nb-source-row__check"
                                           :checked="src.is_active"
                                           @change="toggleSource(src)"
                                           :aria-label="'Toggle ' + src.title">
                                    <span class="nb-source-icon" aria-hidden="true">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="nb-source-row__title" x-text="src.title"></p>
                                        <div class="flex items-center gap-2 mt-0.5">
                                            <span class="nb-badge nb-badge--muted" x-text="src.type_label"></span>
                                            <template x-if="src.source_url">
                                                <a :href="src.source_url" target="_blank" rel="noopener" class="text-[11px] font-semibold text-[#4255FF] hover:underline">Link</a>
                                            </template>
                                        </div>
                                    </div>
                                    <button type="button"
                                            class="text-xs opacity-60 hover:opacity-100 hover:text-[#DC2626] px-1"
                                            @click="deleteSource(src.id)"
                                            title="Remove source"
                                            aria-label="Remove source">×</button>
                                </div>
                            </template>
                        </div>
                    </div>

                    {{-- Tab 2: Syllabus Roadmap --}}
                    <div x-show="leftTab === 'roadmap'" x-cloak class="space-y-3">
                        <div class="flex items-center justify-between px-1">
                            <span class="text-[11px] font-bold uppercase tracking-wide opacity-70">Syllabus Progress</span>
                            <span class="text-xs font-bold text-[#4255FF]">{{ $masteryPercent }}%</span>
                        </div>
                        @forelse ($groupedUnits as $unitName => $unitTopics)
                            <div class="space-y-1">
                                <p class="text-[11px] font-bold uppercase tracking-wide opacity-60 px-2 pt-1">{{ $unitName }}</p>
                                @foreach ($unitTopics as $topic)
                                    <button type="button"
                                            class="nb-topic-btn"
                                            :class="topic && topic.id === {{ $topic->id }} ? 'is-active' : ''"
                                            @click="selectTopic({{ $topic->id }}); centerMode = 'lesson'; mobilePane = 'chat'">
                                        <span class="truncate">{{ $topic->topic_title }}</span>
                                        <span class="nb-badge nb-badge--{{ $topic->priority }} shrink-0">{{ ucfirst($topic->priority) }}</span>
                                    </button>
                                @endforeach
                            </div>
                        @empty
                            <p class="text-xs opacity-70 px-1">No syllabus topics yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </aside>

        {{-- PANE 2: CENTER — Open-Canvas Chat (Thoughts + Action Bar) | Overview | Visual Lesson --}}
        <section class="nb-pane" :class="mobilePane !== 'chat' ? 'is-mobile-hidden' : ''">
            <div class="nb-pane__head">
                <div class="flex items-center gap-2 min-w-0">
                    <div class="nb-mode-tabs" role="tablist">
                        <button type="button" class="nb-mode-tab" :class="centerMode === 'overview' ? 'is-active' : ''" @click="centerMode = 'overview'">Course</button>
                        <button type="button" class="nb-mode-tab" :class="centerMode === 'lesson' ? 'is-active' : ''" @click="centerMode = 'lesson'; lessonStep = 'notes'; $nextTick(() => topic && topic.mermaid_diagram && window.renderMermaidDiagram && window.renderMermaidDiagram($refs.mermaidCanvas, topic.mermaid_diagram))">Lesson</button>
                        <button type="button" class="nb-mode-tab" :class="centerMode === 'chat' ? 'is-active' : ''" @click="centerMode = 'chat'">Chat</button>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <form method="POST" action="{{ route('courses.visibility', $course) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="nb-vis-pill {{ $course->isPublic() ? 'nb-vis-pill--public' : '' }}"
                                title="Click to toggle Public / Private">
                            {{ $course->isPublic() ? 'Public' : 'Share' }}
                        </button>
                    </form>
                    <button x-show="centerMode === 'chat' && chatMessages.length > 0"
                            x-cloak
                            type="button"
                            class="nb-btn nb-btn--sm rounded-full"
                            @click="clearChat()">Clear</button>
                    <button x-show="centerMode === 'lesson'"
                            x-cloak
                            type="button"
                            class="nb-btn nb-btn--primary nb-btn--sm rounded-full"
                            @click="updateTopicStatus('mastered')"
                            :disabled="!topic">Mastered</button>
                </div>
            </div>

            {{-- COURSE VIEW: Structured EdTech Modules -> Lessons Checklist + Live Progress Bar --}}
            <div x-show="centerMode === 'overview'" class="nb-pane__body space-y-4">
                <div class="nb-overview-hero space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="nb-badge">{{ $course->goal_type_label }}</span>
                            <span class="nb-badge nb-badge--muted" x-text="activeSourceCount + ' sources'"></span>
                            <span class="nb-badge nb-badge--muted">{{ $profile->daily_study_minutes ?? 30 }} min/day</span>
                        </div>
                        <span class="text-xs font-extrabold text-[#4255FF]" x-text="masteryPercent + '% complete'"></span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-extrabold leading-tight">{{ $course->title }}</h1>
                    <div class="space-y-1.5">
                        <div class="nb-course-progress">
                            <div class="nb-course-progress__fill" :style="'width: ' + masteryPercent + '%'"></div>
                        </div>
                        <div class="flex items-center justify-between text-xs opacity-75">
                            <span x-text="masteredCount + ' of ' + totalTopics + ' lessons completed'"></span>
                            <span>Follow Modules 1 → {{ max(1, $groupedUnits->count()) }} in order</span>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2 pt-1">
                        <button type="button"
                                class="nb-btn nb-btn--primary nb-btn--sm rounded-full px-4"
                                @click="if (firstUnmasteredTopicId) { selectTopic(firstUnmasteredTopicId); centerMode = 'lesson'; lessonStep = 'notes'; }">
                            Continue Learning →
                        </button>
                        <button type="button" class="nb-btn nb-btn--sm rounded-full px-3.5" @click="generateTool('books_videos', true)">Books &amp; Videos</button>
                        <button type="button" class="nb-btn nb-btn--sm rounded-full px-3.5" @click="generateTool('timeline', true)">7-Day Plan</button>
                        <button type="button" class="nb-btn nb-btn--sm rounded-full px-3.5" @click="generateTool('audio_overview', true)">Audio Overview</button>
                    </div>
                </div>

                @if ($strategy !== '')
                    <div class="nb-overview-card">
                        <p class="text-[11px] font-bold uppercase tracking-wide opacity-65 mb-1">Exam Strategy</p>
                        <p class="text-sm opacity-85 leading-relaxed">{{ $strategy }}</p>
                    </div>
                @endif

                {{-- Structured Modules & Lessons (Coursera / PW / Khan Academy style) --}}
                <div class="space-y-3">
                    @forelse ($groupedUnits as $unitName => $unitTopics)
                        @php $moduleIndex = $loop->iteration; @endphp
                        <div class="nb-module-card">
                            <div class="nb-module-card__head">
                                <div class="min-w-0">
                                    <p class="text-[11px] font-bold uppercase tracking-wide opacity-65">Module {{ $moduleIndex }}</p>
                                    <h2 class="text-sm font-extrabold truncate">{{ $unitName }}</h2>
                                </div>
                                <span class="nb-badge nb-badge--muted shrink-0">{{ $unitTopics->count() }} lessons</span>
                            </div>

                            <div>
                                @foreach ($unitTopics as $lessonItem)
                                    <button type="button"
                                            class="nb-lesson-row"
                                            :class="topic && topic.id === {{ $lessonItem->id }} ? 'is-active' : ''"
                                            @click="selectTopic({{ $lessonItem->id }}); centerMode = 'lesson'; lessonStep = 'notes'">
                                        <span class="nb-status-circle"
                                              :class="isTopicMastered({{ $lessonItem->id }}) ? 'is-done' : (isTopicInProgress({{ $lessonItem->id }}) ? 'is-progress' : '')"
                                              x-text="isTopicMastered({{ $lessonItem->id }}) ? '✓' : '{{ $loop->iteration }}'"></span>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-semibold truncate">{{ $lessonItem->topic_title }}</p>
                                            <p class="text-[11px] opacity-65">Notes · Video · Quiz · Flashcards</p>
                                        </div>
                                        <span class="nb-badge nb-badge--{{ $lessonItem->priority }} shrink-0">{{ ucfirst($lessonItem->priority) }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div class="nb-empty">No modules generated yet. Upload your syllabus PDF inside Sources!</div>
                    @endforelse
                </div>
            </div>

            {{-- CHAT MODE: Calm Gemini Notebook Open Canvas + Thoughts + Action Bar --}}
            <div x-show="centerMode === 'chat'" x-cloak class="nb-pane__body">
                <div class="nb-chat-thread max-w-3xl mx-auto">
                    <template x-if="chatMessages.length === 0">
                        <div class="nb-empty py-10">
                            <p class="text-base font-bold">{{ $course->title }}</p>
                            <p class="mt-1 opacity-75">Ask anything grounded in your <strong x-text="activeSourceCount"></strong> checked sources. Every reply can be saved directly to Studio Notes.</p>
                            <div class="flex flex-wrap justify-center gap-2 mt-4">
                                <button type="button" class="nb-btn nb-btn--sm rounded-full" @click="chatInput = 'Which books and exact chapters should I read for this exam?'; sendChat()">Books &amp; Chapters</button>
                                <button type="button" class="nb-btn nb-btn--sm rounded-full" @click="chatInput = 'Give me a 7-day plan to clear this exam with high-priority topics first'; sendChat()">7-Day Clear Plan</button>
                                <button type="button" class="nb-btn nb-btn--sm rounded-full" @click="chatInput = 'Create 5 likely exam questions from my sources'; sendChat()">Likely PYQs</button>
                            </div>
                        </div>
                    </template>

                    <template x-for="(msg, i) in chatMessages" :key="msg.id || i">
                        <div class="nb-msg" :class="msg.role === 'user' ? 'nb-msg--user' : 'nb-msg--ai'">
                            <template x-if="msg.role === 'user'">
                                <p x-text="msg.text"></p>
                            </template>
                            <template x-if="msg.role !== 'user'">
                                <div>
                                    <template x-if="msg.thoughts">
                                        <div>
                                            <button type="button" class="nb-thoughts-btn" @click="msg.showThoughts = !msg.showThoughts">
                                                <span>• Thoughts</span>
                                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" :class="msg.showThoughts ? 'rotate-180' : ''"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                            </button>
                                            <div x-show="msg.showThoughts" x-cloak class="nb-thoughts-box" x-text="msg.thoughts"></div>
                                        </div>
                                    </template>

                                    <div class="nb-md-rendered" x-html="renderMd(msg.text)"></div>

                                    <template x-if="msg.citations && msg.citations.length > 0">
                                        <div class="nb-cite-row">
                                            <template x-for="c in msg.citations" :key="c.tag">
                                                <span class="nb-cite-chip" x-text="'[' + c.tag + '] ' + c.title"></span>
                                            </template>
                                        </div>
                                    </template>

                                    {{-- Gemini Notebook Message Actions: Save to note | Copy | Thumbs Up | Thumbs Down --}}
                                    <div class="nb-msg-actions">
                                        <button type="button" class="nb-msg-action" @click="saveMessageToNote(msg)" title="Save to Studio Notes">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 17v5"></path><path d="M9 10.76a2 2 0 0 1-1.11 1.79l-1.78.9A2 2 0 0 0 5 15.24V17h14v-1.76a2 2 0 0 0-1.11-1.79l-1.78-.9A2 2 0 0 1 15 10.76V6h1a2 2 0 0 0 0-4H8a2 2 0 0 0 0 4h1z"></path></svg>
                                            <span>Save to note</span>
                                        </button>
                                        <button type="button" class="nb-msg-action" @click="copyMessage(msg)" title="Copy response" aria-label="Copy response">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                                        </button>
                                        <button type="button" class="nb-msg-action" :class="msg.feedback === 'up' ? 'is-active' : ''" @click="toggleFeedback(msg, 'up')" title="Helpful" aria-label="Thumbs up">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"></path></svg>
                                        </button>
                                        <button type="button" class="nb-msg-action" :class="msg.feedback === 'down' ? 'is-active' : ''" @click="toggleFeedback(msg, 'down')" title="Needs improvement" aria-label="Thumbs down">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 15v4a3 3 0 0 0 3 3l4-9V2H5.72a2 2 0 0 0-2 1.7l-1.38 9a2 2 0 0 0 2 2.3zm7-13h2.67A2.31 2.31 0 0 1 22 4v7a2.31 2.31 0 0 1-2.33 2H17"></path></svg>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>

                    <div x-show="chatLoading" x-cloak class="nb-msg nb-msg--ai opacity-70">
                        Thinking with your checked sources…
                    </div>
                </div>
            </div>

            {{-- 4-STEP STRUCTURED LESSON PLAYER (1. Notes & Map | 2. Video & Book | 3. Quiz | 4. Flashcards) --}}
            <div x-show="centerMode === 'lesson'" x-cloak class="nb-pane__body space-y-4">
                <div class="space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="min-w-0">
                            <p x-show="topic" class="text-[11px] font-bold uppercase tracking-wide opacity-65 truncate" x-text="topic ? topic.unit_name : ''"></p>
                            <h2 class="text-lg font-extrabold leading-snug" x-text="topic ? topic.topic_title : 'Select a lesson from Course'"></h2>
                        </div>
                        <button type="button" class="nb-btn nb-btn--sm rounded-full shrink-0" @click="regenerateLesson()" :disabled="regenerating || !topic">
                            <span x-show="!regenerating">Refresh</span>
                            <span x-show="regenerating" x-cloak>Refreshing…</span>
                        </button>
                    </div>

                    <div class="nb-step-strip" role="tablist" aria-label="Lesson steps">
                        <button type="button" class="nb-step-btn" :class="lessonStep === 'notes' ? 'is-active' : ''" @click="lessonStep = 'notes'; $nextTick(() => topic && topic.mermaid_diagram && window.renderMermaidDiagram && window.renderMermaidDiagram($refs.mermaidCanvas, topic.mermaid_diagram))">1. Notes &amp; Map</button>
                        <button type="button" class="nb-step-btn" :class="lessonStep === 'resources' ? 'is-active' : ''" @click="lessonStep = 'resources'">2. Video &amp; Book</button>
                        <button type="button" class="nb-step-btn" :class="lessonStep === 'quiz' ? 'is-active' : ''" @click="lessonStep = 'quiz'">3. Quiz</button>
                        <button type="button" class="nb-step-btn" :class="lessonStep === 'flashcards' ? 'is-active' : ''" @click="lessonStep = 'flashcards'">4. Flashcards</button>
                    </div>
                </div>

                <div x-show="loadingTopic" x-cloak class="nb-empty py-8">Loading lesson &amp; diagram…</div>
                <div x-show="!loadingTopic && errorNotice" x-cloak class="nb-alert nb-alert--error" x-text="errorNotice"></div>

                {{-- Step 1: Notes & Visual Map --}}
                <div x-show="!loadingTopic && !errorNotice && lessonStep === 'notes'" class="space-y-4">
                    <div x-show="topic && topic.mermaid_diagram" x-cloak class="nb-mermaid-box">
                        <p class="text-[11px] font-bold uppercase tracking-wide opacity-65 mb-2">Visual Concept Map</p>
                        <div x-ref="mermaidCanvas"></div>
                    </div>
                    <article class="nb-markdown nb-md-rendered" x-html="renderedLessonHtml"></article>
                    <div x-show="!renderedLessonHtml" x-cloak class="nb-empty">
                        Open the <strong>Course</strong> tab and click any lesson to begin.
                    </div>
                </div>

                {{-- Step 2: Embedded Video Lecture (Teacher URL) + PDF Notes + Book Chapter Guide --}}
                <div x-show="!loadingTopic && lessonStep === 'resources'" x-cloak class="space-y-3">
                    <template x-if="topic && topic.youtube_embed_url">
                        <div class="nb-overview-card space-y-2">
                            <p class="text-xs font-extrabold uppercase tracking-wide opacity-65">Course Video Lecture</p>
                            <div class="aspect-video w-full overflow-hidden rounded-xl border border-[#E2E7F0] bg-[#18191C]">
                                <iframe :src="topic.youtube_embed_url"
                                        class="w-full h-full"
                                        title="Lesson video lecture"
                                        loading="lazy"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen></iframe>
                            </div>
                        </div>
                    </template>

                    <template x-if="topic && topic.notes_pdf_url">
                        <div class="nb-overview-card flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <p class="text-xs font-extrabold uppercase tracking-wide opacity-65">Teacher Lesson PDF Notes</p>
                                <p class="text-xs opacity-75">Download or view the official PDF attached to this lesson.</p>
                            </div>
                            <a :href="topic.notes_pdf_url" target="_blank" rel="noopener noreferrer" class="nb-btn nb-btn--primary nb-btn--sm rounded-full">
                                Open PDF Notes ↗
                            </a>
                        </div>
                    </template>

                    <div class="nb-overview-card space-y-2">
                        <p class="text-xs font-extrabold uppercase tracking-wide opacity-65">Best Video Lectures</p>
                        <p class="text-sm opacity-80">Watch focused lectures matching this exact topic before solving PYQs.</p>
                        <template x-if="topic">
                            <a :href="youtubeSearchUrl(topic.topic_title + ' ' + @js($course->title) + ' lecture')"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="nb-btn nb-btn--sm rounded-full inline-flex">
                                Search Topic on YouTube ↗
                            </a>
                        </template>
                    </div>
                    <div class="nb-overview-card space-y-2">
                        <p class="text-xs font-extrabold uppercase tracking-wide opacity-65">Recommended Textbooks &amp; Chapters</p>
                        <p class="text-sm opacity-80">Generate your complete syllabus-mapped textbook &amp; YouTube chapter guide in the Studio panel.</p>
                        <button type="button" class="nb-btn nb-btn--sm rounded-full" @click="generateTool('books_videos', true)">Open Books &amp; Videos Guide →</button>
                    </div>
                </div>

                {{-- Step 3: Inline Practice Quiz --}}
                <div x-show="!loadingTopic && lessonStep === 'quiz'" x-cloak class="space-y-3">
                    <button type="button" class="nb-btn nb-btn--primary rounded-full" @click="loadNotebookQuiz(topic ? topic.id : null)" :disabled="quizLoading || !topic">
                        <span x-show="!quizLoading">Generate Exam Question</span>
                        <span x-show="quizLoading" x-cloak>Generating…</span>
                    </button>
                    <template x-if="quizQuestion">
                        <div class="nb-overview-card space-y-2">
                            <p class="text-sm font-bold" x-text="quizQuestion.question"></p>
                            <template x-for="(opt, idx) in (quizQuestion.options || [])" :key="idx">
                                <button type="button" class="nb-topic-btn border border-[#E2E7F0]" @click="submitNotebookQuiz(topic ? topic.id : null, opt)" x-text="opt"></button>
                            </template>
                        </div>
                    </template>
                    <p x-show="quizFeedback" x-cloak class="text-xs font-medium p-3 rounded-xl bg-[#EEF0FF] text-[#2F3EC2]" x-text="quizFeedback"></p>
                </div>

                {{-- Step 4: Inline Flashcards --}}
                <div x-show="!loadingTopic && lessonStep === 'flashcards'" x-cloak class="space-y-3">
                    <button type="button" class="nb-btn nb-btn--primary rounded-full" @click="generateFlashcards()" :disabled="loadingFlashcards || !topic">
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
            </div>

            {{-- Sticky Previous / Mark Complete & Next Bar on Lesson Mode --}}
            <div x-show="centerMode === 'lesson' && topic" x-cloak class="nb-player-footer">
                <button type="button" class="nb-btn nb-btn--sm rounded-full" :disabled="!prevTopicId" @click="prevTopicId && (lessonStep = 'notes', selectTopic(prevTopicId))">← Previous</button>
                <span class="text-xs font-semibold opacity-70" x-text="(currentTopicIndex + 1) + ' / ' + orderedTopicIds.length"></span>
                <button type="button" class="nb-btn nb-btn--primary nb-btn--sm rounded-full px-4" @click="completeAndNext()">
                    <span x-text="nextTopicId ? 'Mark Complete & Next →' : 'Mark Course Complete ✓'"></span>
                </button>
            </div>

            {{-- Floating Pill Composer --}}
            <form x-show="centerMode !== 'lesson'" class="nb-pill-composer" @submit.prevent="sendChat()">
                <input type="text"
                       x-model="chatInput"
                       placeholder="Ask a question or create something…"
                       class="nb-pill-composer__input">
                <span class="nb-pill-source-chip" x-text="activeSourceCount + (activeSourceCount === 1 ? ' source' : ' sources')"></span>
                <button type="submit" class="nb-pill-send" :disabled="chatLoading" aria-label="Send message">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="19" x2="12" y2="5"></line><polyline points="5 12 12 5 19 12"></polyline></svg>
                </button>
            </form>
            <p x-show="centerMode !== 'lesson'" class="nb-disclaimer">Mudgal-Study can make mistakes, so double-check it.</p>
        </section>

        {{-- PANE 3: RIGHT — Gemini Notebook Studio (Lang Banner + 2-Col Pills + DB Saved Artifacts Feed ↔ Full-Height Reader) --}}
        <aside class="nb-pane" :class="mobilePane !== 'studio' ? 'is-mobile-hidden' : ''">
            <div class="nb-pane__head">
                <template x-if="studioView === 'grid'">
                    <h2 class="nb-pane__title">Studio</h2>
                </template>
                <template x-if="studioView === 'detail'">
                    <button type="button" class="inline-flex items-center gap-1.5 text-sm font-bold hover:opacity-80 min-w-0" @click="studioView = 'grid'">
                        <svg class="shrink-0" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                        <span class="truncate" x-text="activeArtifact ? activeArtifact.title : studioToolLabel(activeTool)"></span>
                    </button>
                </template>

                <div class="flex items-center gap-2 shrink-0">
                    <template x-if="studioView === 'detail' && ['audio_overview', 'books_videos', 'briefing_doc', 'faq', 'timeline', 'mind_map', 'study_guide'].includes(activeTool)">
                        <button type="button" class="nb-btn nb-btn--sm rounded-full text-[11px]" @click="generateTool(activeTool, true)" :disabled="studioLoading">Regenerate</button>
                    </template>
                    <span x-show="studioView === 'grid'" class="nb-badge nb-badge--muted" x-text="studioArtifacts.length + ' saved'"></span>
                </div>
            </div>

            <div class="nb-pane__body space-y-3">
                {{-- GRID VIEW: Language Banner + 2-Col Pills + Saved Artifacts Feed --}}
                <div x-show="studioView === 'grid'" class="space-y-3.5">
                    <div class="nb-lang-banner">
                        Create an <strong>Audio Overview</strong> in:
                        <span>हिन्दी, বাংলা, ગુજરાતી, ಕನ್ನಡ, മലയാളം, मराठी, ਪੰਜਾਬੀ, தமிழ், తెలుగు</span>
                    </div>

                    <div class="nb-tool-grid mb-0">
                        <button type="button" class="nb-tool-card" @click="generateTool('audio_overview', true)">
                            <span class="nb-icon-badge nb-icon-badge--emerald"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 18v-6a9 9 0 0 1 18 0v6"></path><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path></svg></span>
                            <span class="truncate">Audio Overview</span>
                        </button>
                        <button type="button" class="nb-tool-card" @click="generateTool('books_videos', true)">
                            <span class="nb-icon-badge nb-icon-badge--amber"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polygon points="23 7 16 12 23 17 23 7"></polygon><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect></svg></span>
                            <span class="truncate">Books &amp; Videos</span>
                        </button>
                        <button type="button" class="nb-tool-card" @click="generateTool('briefing_doc', true)">
                            <span class="nb-icon-badge"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><line x1="8" y1="13" x2="16" y2="13"></line><line x1="8" y1="17" x2="13" y2="17"></line></svg></span>
                            <span class="truncate">Briefing Doc</span>
                        </button>
                        <button type="button" class="nb-tool-card" @click="generateTool('mind_map', true)">
                            <span class="nb-icon-badge nb-icon-badge--emerald"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="3"></circle><circle cx="4" cy="6" r="2"></circle><circle cx="20" cy="6" r="2"></circle><circle cx="12" cy="20" r="2"></circle><line x1="9.5" y1="10.5" x2="5.8" y2="7.5"></line><line x1="14.5" y1="10.5" x2="18.2" y2="7.5"></line><line x1="12" y1="15" x2="12" y2="18"></line></svg></span>
                            <span class="truncate">Mind Map</span>
                        </button>
                        <button type="button" class="nb-tool-card" @click="generateTool('timeline', true)">
                            <span class="nb-icon-badge"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg></span>
                            <span class="truncate">Study Plan</span>
                        </button>
                        <button type="button" class="nb-tool-card" @click="openStaticTool('flashcards')">
                            <span class="nb-icon-badge nb-icon-badge--amber"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="5" width="18" height="14" rx="2"></rect><line x1="3" y1="10" x2="21" y2="10"></line></svg></span>
                            <span class="truncate">Flashcards</span>
                        </button>
                        <button type="button" class="nb-tool-card" @click="openStaticTool('quiz')">
                            <span class="nb-icon-badge nb-icon-badge--amber"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg></span>
                            <span class="truncate">Quiz / PYQ</span>
                        </button>
                        <button type="button" class="nb-tool-card" @click="generateTool('faq', true)">
                            <span class="nb-icon-badge"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg></span>
                            <span class="truncate">Exam FAQs</span>
                        </button>
                        <button type="button" class="nb-tool-card" @click="generateTool('study_guide', true)">
                            <span class="nb-icon-badge"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg></span>
                            <span class="truncate">Study Guide</span>
                        </button>
                        <button type="button" class="nb-tool-card" @click="openStaticTool('notes')">
                            <span class="nb-icon-badge nb-icon-badge--slate"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg></span>
                            <span class="truncate">New Note</span>
                        </button>
                    </div>

                    {{-- Saved Studio Artifacts Feed (DB-persisted, syncs across devices!) --}}
                    <div class="nb-artifact-list">
                        <template x-if="studioArtifacts.length === 0">
                            <p class="text-xs opacity-65 text-center py-4">Generated notes, Audio Overviews, Books &amp; Videos, and Mind Maps will appear here.</p>
                        </template>

                        <template x-for="art in studioArtifacts" :key="art.id">
                            <div class="nb-artifact-row" @click="openArtifact(art)">
                                <span class="nb-icon-badge nb-icon-badge--slate shrink-0">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="nb-artifact-row__title" x-text="art.title"></p>
                                    <p class="nb-artifact-row__meta" x-text="art.source_count + ' source' + (art.source_count === 1 ? '' : 's') + ' · ' + (art.created_at_human || 'saved')"></p>
                                </div>
                                <span x-show="art.is_unread" class="nb-unread-dot" title="Unread"></span>
                                <button type="button"
                                        class="text-xs opacity-50 hover:opacity-100 hover:text-[#DC2626] px-1.5 py-1 rounded"
                                        @click.stop="deleteArtifact(art.id)"
                                        title="Delete"
                                        aria-label="Delete artifact">×</button>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- FULL-HEIGHT READER VIEW --}}
                <div x-show="studioView === 'detail'" x-cloak class="space-y-3">
                    <div x-show="studioLoading" x-cloak class="nb-empty py-8">Generating from your checked sources…</div>

                    <div x-show="!studioLoading && ['audio_overview', 'books_videos', 'briefing_doc', 'faq', 'timeline', 'study_guide', 'notes'].includes(activeTool) && (activeArtifact || studioOutputs[activeTool])" class="space-y-2.5">
                        <div x-show="activeTool === 'audio_overview'" class="flex items-center gap-2">
                            <button type="button" class="nb-btn nb-btn--primary nb-btn--sm rounded-full flex-1" @click="playAudio()" x-show="!isSpeaking">Play Voice Overview</button>
                            <button type="button" class="nb-btn nb-btn--sm nb-btn--danger rounded-full flex-1" @click="stopAudio()" x-show="isSpeaking" x-cloak>Stop Audio</button>
                        </div>
                        <div class="nb-studio-output nb-md-rendered" x-html="renderMd(activeArtifact ? activeArtifact.content : studioOutputs[activeTool])"></div>
                    </div>

                    <div x-show="!studioLoading && activeTool === 'mind_map'" x-cloak class="nb-mermaid-box">
                        <div x-ref="studioMindMap"></div>
                    </div>

                    <div x-show="activeTool === 'quiz'" x-cloak class="space-y-3">
                        <button type="button" class="nb-btn nb-btn--primary rounded-full w-full" @click="loadNotebookQuiz(topic ? topic.id : null)" :disabled="quizLoading || !topic">
                            <span x-show="!quizLoading">Generate Exam Question</span>
                            <span x-show="quizLoading" x-cloak>Generating…</span>
                        </button>
                        <template x-if="quizQuestion">
                            <div class="p-3 rounded-xl border border-[#E2E7F0] space-y-2">
                                <p class="text-sm font-semibold" x-text="quizQuestion.question"></p>
                                <template x-for="(opt, idx) in (quizQuestion.options || [])" :key="idx">
                                    <button type="button" class="nb-topic-btn border border-[#E2E7F0]" @click="submitNotebookQuiz(topic ? topic.id : null, opt)" x-text="opt"></button>
                                </template>
                            </div>
                        </template>
                        <p x-show="quizFeedback" x-cloak class="text-xs font-medium p-2.5 rounded-lg bg-[#EEF0FF] text-[#2F3EC2]" x-text="quizFeedback"></p>
                    </div>

                    <div x-show="activeTool === 'flashcards'" x-cloak class="space-y-3">
                        <button type="button" class="nb-btn nb-btn--primary rounded-full w-full" @click="generateFlashcards()" :disabled="loadingFlashcards || !topic">
                            <span x-show="!loadingFlashcards">Generate Flashcards</span>
                            <span x-show="loadingFlashcards" x-cloak>Creating…</span>
                        </button>
                        <div class="space-y-2">
                            <template x-for="(card, idx) in flashcards" :key="idx">
                                <div class="p-3 rounded-xl border border-[#E2E7F0]">
                                    <p class="text-xs font-bold text-[#4255FF]" x-text="card.front || card.question"></p>
                                    <p class="text-xs opacity-80 mt-1" x-text="card.back || card.answer"></p>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div x-show="activeTool === 'notes' && !activeArtifact" x-cloak class="space-y-2.5">
                        <input type="text" x-model="noteTitle" placeholder="Note title (optional)" class="nb-input">
                        <textarea rows="14" x-model="notesText" placeholder="Write key formulas, exam traps, or quick reminders…" class="nb-textarea"></textarea>
                        <button type="button" class="nb-btn nb-btn--primary rounded-full w-full" @click="saveNoteFromEditor()" :disabled="noteSaving">
                            <span x-show="!noteSaving">Save Note to Database</span>
                            <span x-show="noteSaving" x-cloak>Saving…</span>
                        </button>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    {{-- Toast Notification --}}
    <div x-show="toastNotice" x-cloak class="nb-toast" x-text="toastNotice"></div>

    {{-- Add Source Modal --}}
    <div x-show="addOpen" x-cloak class="nb-modal-backdrop" @click.self="addOpen = false">
        <div class="nb-modal" role="dialog" aria-modal="true" aria-labelledby="nb-add-src-title">
            <div class="flex items-center justify-between gap-2 mb-4">
                <div>
                    <h2 id="nb-add-src-title" class="text-lg font-extrabold">Add Source to Notebook</h2>
                    <p class="text-xs opacity-70">PDF, Syllabus, PYQ, Notes, Image, Web Article, or YouTube lecture.</p>
                </div>
                <button type="button" class="nb-btn nb-btn--sm rounded-full" @click="addOpen = false">Close</button>
            </div>

            <div x-show="error" x-cloak class="nb-alert nb-alert--error" x-text="error"></div>

            <div class="space-y-3.5">
                <div>
                    <label for="src_type" class="nb-label">Source Type</label>
                    <select id="src_type" x-model="sourceType" class="nb-select">
                        <option value="pdf">PDF Document</option>
                        <option value="syllabus">Syllabus</option>
                        <option value="pyq">Previous Year Question Paper (PYQ)</option>
                        <option value="text">Pasted Notes / Text</option>
                        <option value="image">Handwritten Image / Diagram</option>
                        <option value="url">Web Article Link</option>
                        <option value="youtube">YouTube Lecture Link</option>
                    </select>
                </div>

                <div>
                    <label for="src_title" class="nb-label">Source Title</label>
                    <input id="src_title" type="text" x-model="title" placeholder="e.g., OS Unit 2 Deadlocks Notes" class="nb-input">
                </div>

                <div x-show="['pdf', 'syllabus', 'pyq', 'image'].includes(sourceType)">
                    <label for="src_file" class="nb-label">Upload File (PDF, TXT, MD, PNG, JPG)</label>
                    <input id="src_file" type="file" accept=".pdf,.txt,.md,.png,.jpg,.jpeg,.webp" @change="onFileChange($event)" class="nb-input text-xs">
                </div>

                <div x-show="['url', 'youtube'].includes(sourceType)" x-cloak>
                    <label for="src_url" class="nb-label">URL</label>
                    <input id="src_url" type="url" x-model="sourceUrl" placeholder="https://..." class="nb-input">
                </div>

                <div>
                    <label for="src_text" class="nb-label">Paste Text / Notes <span class="font-normal opacity-65">(optional if file uploaded)</span></label>
                    <textarea id="src_text" rows="4" x-model="contentText" placeholder="Paste syllabus units, PYQ questions, or key lecture notes…" class="nb-textarea"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#EDF0F7]">
                    <button type="button" class="nb-btn rounded-full" @click="addOpen = false">Cancel</button>
                    <button type="button" class="nb-btn nb-btn--primary rounded-full" @click="submitSource()" :disabled="saving">
                        <span x-show="!saving">Add Source</span>
                        <span x-show="saving" x-cloak>Uploading…</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
{{-- END: study/workspace.blade.php --}}
