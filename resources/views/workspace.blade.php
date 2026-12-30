@extends('layouts.professor')

@section('title', $course->title . ' — Study Workspace')

@section('content')
@php
    $workspaceConfig = [
        'courseId' => $course->id,
        'csrfToken' => csrf_token(),
        'preferredLanguage' => $profile->preferred_language,
        'learningStyle' => $profile->learning_style,
        'masteryPercent' => $masteryPercent,
        'masteredCount' => $masteredCount,
        'totalTopics' => $totalTopics,
        'initialTopicId' => $activeTopic?->id,
        'weightageBreakdown' => $course->exam_pattern_summary['weightage_breakdown'] ?? [],
        'topicStatuses' => $topics->pluck('status', 'id')->toArray(),
        'routes' => [
            'topicLoad' => route('workspace.topic.load', ['course' => $course->id, 'topic' => '__TOPIC__']),
            'topicRegenerate' => route('workspace.topic.regenerate', ['course' => $course->id, 'topic' => '__TOPIC__']),
            'topicStatus' => route('workspace.topic.status', ['course' => $course->id, 'topic' => '__TOPIC__']),
            'updatePreferences' => route('profile.preferences.update'),
        ],
    ];

    $quizConfig = [
        'csrfToken' => csrf_token(),
        'initialTopicId' => $activeTopic?->id,
        'generateRouteTemplate' => route('workspace.quiz.generate', ['course' => $course->id, 'topic' => '__TOPIC__']),
        'submitRouteTemplate' => route('workspace.quiz.submit', ['course' => $course->id, 'topic' => '__TOPIC__']),
    ];
@endphp

<div x-data="professorWorkspace(@js($workspaceConfig))">
    {{-- START: Sticky Workspace Header Bar (Course Switcher, Language/Style Quick-Toggle, Mastery Progress) --}}
    <header class="prof-topbar flex-wrap lg:flex-nowrap">
        <div class="flex items-center gap-2.5 min-w-0">
            <button type="button"
                    class="prof-btn-secondary lg:hidden"
                    @click="drawerOpen = true"
                    aria-label="Open syllabus topic drawer">
                Syllabus
            </button>

            <a href="{{ route('dashboard') }}" class="prof-brand">
                <span class="prof-brand-mark">P</span>
            </a>

            <div class="min-w-0">
                <label for="course-switcher" class="sr-only">Switch course</label>
                <select id="course-switcher"
                        class="prof-select py-1.5 text-sm font-semibold min-h-[40px] max-w-[260px]"
                        @change="switchCourse($event.target.value)">
                    @foreach ($courses as $item)
                        <option value="{{ route('workspace.show', $item) }}" @selected($item->id === $course->id)>
                            {{ $item->title }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Language & Style Quick-Toggle --}}
        <div class="flex flex-wrap items-center gap-2">
            <select x-model="preferredLanguage"
                    @change="saveQuickPreferences()"
                    aria-label="Preferred language"
                    class="prof-select min-h-[38px] py-1 text-xs font-semibold w-auto">
                @foreach ($languages as $lang)
                    <option value="{{ $lang }}">{{ $lang }}</option>
                @endforeach
            </select>

            <select x-model="learningStyle"
                    @change="saveQuickPreferences()"
                    aria-label="Learning style"
                    class="prof-select min-h-[38px] py-1 text-xs font-semibold w-auto">
                @foreach ($styles as $styleKey => $styleLabel)
                    <option value="{{ $styleKey }}">{{ $styleLabel }}</option>
                @endforeach
            </select>

            <div class="hidden sm:flex items-center gap-2 min-w-[160px] pl-2">
                <div class="prof-progress-track">
                    <div class="prof-progress-fill" :style="'width: ' + masteryPercent + '%'"></div>
                </div>
                <span class="text-xs font-bold text-[#1B6B5A] whitespace-nowrap" x-text="masteryPercent + '%'"></span>
            </div>
        </div>
    </header>
    {{-- END: Sticky Workspace Header Bar --}}

    {{-- START: Mobile Slide-Over Drawer for Syllabus Tree --}}
    <div x-show="drawerOpen"
         x-cloak
         class="workspace-drawer-backdrop lg:hidden"
         @click="drawerOpen = false"></div>

    <aside class="workspace-drawer-panel lg:hidden" :class="drawerOpen ? 'is-open' : ''" aria-label="Mobile syllabus navigation">
        <div class="flex items-center justify-between mb-3 pb-2 border-b border-[#D9D3C7]">
            <h2 class="font-display text-base font-bold">Syllabus Roadmap</h2>
            <button type="button" class="prof-btn-secondary min-h-[36px] py-1 px-2.5 text-xs" @click="drawerOpen = false">Close</button>
        </div>
        <div class="space-y-4">
            @foreach ($groupedUnits as $unitName => $unitTopics)
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#65717C] mb-1.5 px-1">{{ $unitName }}</p>
                    <div class="space-y-1">
                        @foreach ($unitTopics as $item)
                            <button type="button"
                                    class="topic-row"
                                    :class="topic && topic.id === {{ $item->id }} ? 'is-active' : ''"
                                    @click="selectTopic({{ $item->id }})">
                                <div class="flex items-start gap-2 min-w-0">
                                    <span class="status-dot mt-1.5"
                                          :class="'status-dot-' + (topicStatuses[{{ $item->id }}] || '{{ $item->status }}')"></span>
                                    <span class="text-sm font-medium leading-snug">{{ $item->topic_title }}</span>
                                </div>
                                <span class="badge-priority-{{ $item->priority }}">{{ $item->priority }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </aside>
    {{-- END: Mobile Slide-Over Drawer --}}

    {{-- START: Desktop 28% / 72% Split Workspace --}}
    <div class="workspace-layout">
        {{-- Left 28% Interactive Syllabus Topic Tree --}}
        <aside class="workspace-sidebar hidden lg:block" aria-label="Syllabus topic tree">
            <div class="flex items-center justify-between mb-3 pb-2 border-b border-[#D9D3C7]">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#1B6B5A]">Syllabus Tree</p>
                    <p class="text-xs text-[#65717C]">
                        <span x-text="masteredCount"></span> / <span x-text="totalTopics"></span> mastered
                    </p>
                </div>
                <span class="text-xs font-semibold text-[#48535E]">{{ $course->goal_type_label }}</span>
            </div>

            <div class="space-y-5">
                @foreach ($groupedUnits as $unitName => $unitTopics)
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-[#65717C] mb-1.5 px-1">{{ $unitName }}</p>
                        <div class="space-y-1">
                            @foreach ($unitTopics as $item)
                                <button type="button"
                                        class="topic-row"
                                        :class="topic && topic.id === {{ $item->id }} ? 'is-active' : ''"
                                        @click="selectTopic({{ $item->id }})">
                                    <div class="flex items-start gap-2 min-w-0">
                                        <span class="status-dot mt-1.5"
                                              :class="'status-dot-' + (topicStatuses[{{ $item->id }}] || '{{ $item->status }}')"></span>
                                        <span class="text-sm font-medium leading-snug">{{ $item->topic_title }}</span>
                                    </div>
                                    <span class="badge-priority-{{ $item->priority }}">{{ $item->priority }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </aside>

        {{-- Right 72% Visual Learning Canvas --}}
        <main class="workspace-canvas space-y-4">
            {{-- Inline Feedback Banners --}}
            <div x-show="statusNotice" x-cloak class="p-3 rounded-lg bg-[#DFECE8] border border-[#1B6B5A]/30 text-[#12493D] text-sm font-medium" x-text="statusNotice"></div>
            <div x-show="errorNotice" x-cloak class="p-3 rounded-lg bg-[#F6E2DE] border border-[#A33B2E]/30 text-[#A33B2E] text-sm font-medium" x-text="errorNotice"></div>

            {{-- Topic Header & Status Controls --}}
            <section class="prof-card flex flex-wrap items-start justify-between gap-4">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-1.5">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#65717C]" x-text="topic ? topic.unit_name : 'Select a Topic'"></span>
                        <span x-show="topic" :class="topic ? 'badge-priority-' + topic.priority : ''" x-text="topic ? topic.priority : ''"></span>
                    </div>
                    <h1 class="font-display text-2xl sm:text-3xl font-bold leading-tight" x-text="topic ? topic.topic_title : '{{ addslashes($course->title) }}'"></h1>
                </div>

                <div class="flex flex-wrap items-center gap-2" x-show="topic">
                    <button type="button"
                            class="prof-btn-secondary"
                            :disabled="regenerating"
                            @click="regenerateLesson()">
                        <span x-show="!regenerating">Refresh Lesson</span>
                        <span x-show="regenerating" x-cloak>Refreshing...</span>
                    </button>

                    <button type="button"
                            class="prof-btn-primary"
                            x-show="topic && topic.status !== 'mastered'"
                            @click="updateTopicStatus('mastered')">
                        Mark Mastered
                    </button>

                    <button type="button"
                            class="prof-btn-secondary"
                            x-show="topic && topic.status === 'mastered'"
                            @click="updateTopicStatus('in_progress')">
                        Mastered · Reopen
                    </button>
                </div>
            </section>

            {{-- Canvas Navigation Tabs --}}
            <nav class="canvas-tabs" aria-label="Learning canvas views">
                <button type="button" class="canvas-tab-btn" :class="activeTab === 'lesson' ? 'is-active' : ''" @click="activeTab = 'lesson'">
                    Structured Lesson
                </button>
                <button type="button" class="canvas-tab-btn" :class="activeTab === 'diagram' ? 'is-active' : ''" @click="activeTab = 'diagram'">
                    Visual Diagram
                </button>
                <button type="button" class="canvas-tab-btn" :class="activeTab === 'quiz' ? 'is-active' : ''" @click="activeTab = 'quiz'">
                    Practice Quiz
                </button>
                <button type="button" class="canvas-tab-btn" :class="activeTab === 'pattern' ? 'is-active' : ''" @click="activeTab = 'pattern'">
                    Exam Pattern
                </button>
            </nav>

            {{-- Loading Skeleton --}}
            <div x-show="loadingTopic" x-cloak class="prof-card py-12 text-center">
                <p class="font-display text-lg font-bold text-[#1B6B5A]">Preparing your personalized lesson...</p>
                <p class="text-xs text-[#65717C] mt-1">Adapting to <span x-text="preferredLanguage"></span> with <span x-text="learningStyle.replaceAll('_', ' ')"></span>.</p>
            </div>

            {{-- Tab 1: Structured Lesson --}}
            <section x-show="!loadingTopic && activeTab === 'lesson'" class="prof-card">
                <article class="lesson-prose" x-html="renderedLessonHtml"></article>
            </section>

            {{-- Tab 2: Visual Mermaid Diagram --}}
            <section x-show="!loadingTopic && activeTab === 'diagram'" x-cloak class="prof-card space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-display text-xl font-bold">Interactive Concept Map</h2>
                    <span class="font-mono-tech text-xs text-[#65717C]">Mermaid.js</span>
                </div>
                <div class="mermaid-stage" x-ref="mermaidCanvas"></div>
            </section>

            {{-- Tab 3: Adaptive Practice Quiz Engine --}}
            <section x-show="activeTab === 'quiz'"
                     x-cloak
                     x-data="quizEngine(@js($quizConfig))"
                     @prof-topic-changed.window="handleTopicChange($event)"
                     class="prof-card space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-[#D9D3C7]">
                    <div>
                        <h2 class="font-display text-xl font-bold">Adaptive Practice Quiz</h2>
                        <p class="text-xs text-[#48535E]">Generated live in your preferred language with AI remediation for every mistake.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <select x-model="difficulty" class="prof-select min-h-[38px] py-1 text-xs font-semibold w-auto">
                            <option value="adaptive">Adaptive</option>
                            <option value="foundational">Foundational</option>
                            <option value="exam_hard">Exam Hard</option>
                        </select>
                        <button type="button" class="prof-btn-primary" :disabled="loadingQuestion" @click="generateQuestion()">
                            <span x-show="!loadingQuestion">New Question</span>
                            <span x-show="loadingQuestion" x-cloak>Generating...</span>
                        </button>
                    </div>
                </div>

                <div x-show="errorMessage" x-cloak class="p-3 rounded-lg bg-[#F6E2DE] text-[#A33B2E] text-sm" x-text="errorMessage"></div>

                <template x-if="!question && !loadingQuestion">
                    <div class="py-8 text-center text-sm text-[#48535E]">
                        Click <strong>New Question</strong> to test your grasp of this topic.
                    </div>
                </template>

                <template x-if="question">
                    <div class="space-y-4">
                        <p class="text-base font-semibold leading-relaxed" x-text="question"></p>

                        <div class="grid gap-2.5">
                            <template x-for="(label, key) in options" :key="key">
                                <button type="button"
                                        class="quiz-option"
                                        :class="optionClasses(key)"
                                        :disabled="!!result"
                                        @click="selectedOption = key">
                                    <span class="quiz-key-badge" x-text="key"></span>
                                    <span class="text-sm leading-snug" x-text="label"></span>
                                </button>
                            </template>
                        </div>

                        <div x-show="!result" class="flex justify-end">
                            <button type="button"
                                    class="prof-btn-primary"
                                    :disabled="!selectedOption || submitting"
                                    @click="submitAnswer()">
                                <span x-show="!submitting">Submit Answer</span>
                                <span x-show="submitting" x-cloak>Evaluating...</span>
                            </button>
                        </div>

                        <div x-show="result"
                             x-cloak
                             class="p-4 rounded-xl border space-y-2"
                             :class="result && result.is_correct ? 'bg-[#DFECE8] border-[#1B6B5A]/40' : 'bg-[#F6E5DA] border-[#C86D3B]/40'">
                            <p class="font-display text-lg font-bold"
                               :class="result && result.is_correct ? 'text-[#12493D]' : 'text-[#8E441F]'"
                               x-text="result && result.is_correct ? 'Correct Answer!' : 'Let’s fix that concept'"></p>
                            <div class="lesson-prose text-sm" x-html="remediationHtml"></div>
                        </div>
                    </div>
                </template>
            </section>

            {{-- Tab 4: Exam Pattern & Chart.js Weightage Breakdown --}}
            <section x-show="activeTab === 'pattern'" x-cloak class="prof-card space-y-5">
                <div>
                    <h2 class="font-display text-xl font-bold mb-1">Exam Pattern & Strategy</h2>
                    <p class="text-sm text-[#48535E]">{{ $course->exam_pattern_summary['study_strategy'] ?? 'Prioritize high-weightage units and run daily practice quizzes.' }}</p>
                </div>

                @if (! empty($course->exam_pattern_summary['weightage_breakdown']))
                    <div class="prof-card-panel">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#65717C] mb-3">Estimated Unit Weightage (%)</p>
                        <div class="h-64 relative">
                            <canvas x-ref="patternChart"></canvas>
                        </div>
                    </div>
                @endif

                @if (! empty($course->exam_pattern_summary['question_types']))
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($course->exam_pattern_summary['question_types'] as $qt)
                            <div class="prof-card-panel">
                                <p class="text-xs font-bold uppercase text-[#1B6B5A]">{{ $qt['share_percent'] ?? 0 }}% Share</p>
                                <p class="font-semibold text-sm mt-1">{{ $qt['type'] ?? 'Question Type' }}</p>
                                <p class="text-xs text-[#48535E] mt-1">{{ $qt['tip'] ?? '' }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </main>
    </div>
    {{-- END: Desktop 28% / 72% Split Workspace --}}
</div>
@endsection
