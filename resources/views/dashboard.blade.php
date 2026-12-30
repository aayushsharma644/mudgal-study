{{-- START: dashboard.blade.php - Option A Student Focus Hub (70/30 Split: Continue Studying + Notebooks Grid | Sticky Daily Rail) --}}
@extends('layouts.app-notebook', ['switcherCourses' => $allCourses])

@section('title', 'My Notebooks — Mudgal-Study')

@section('content')
@php
    $firstName = strtok(auth()->user()->name, ' ') ?: auth()->user()->name;
@endphp
<main class="nb-dash space-y-5"
      x-data="{
          createOpen: {{ ($errors->any() || request()->query('create')) ? 'true' : 'false' }},
          welcomeOpen: {{ $showWelcomeModal ? 'true' : 'false' }},
          submitting: false,
          goalType: '{{ old('goal_type', 'university_exam') }}',
          visibility: '{{ old('visibility', 'private') }}',
          uniChoice: '',
          uniCustom: '{{ old('university', '') }}',
          degree: '{{ old('degree', 'B.Tech') }}',
          branch: '{{ old('branch', 'CSE') }}',
          semester: '{{ old('semester', 'Sem 4') }}',
          examName: '{{ old('exam_name', 'GATE') }}',
          targetYear: '{{ old('target_year', '2027') }}',
          skillLevel: '{{ old('skill_level', 'Beginner') }}',
          skillFocus: '{{ old('skill_focus', 'DSA & Algorithms') }}',
          syllabusFile: '',
          pyqFile: '',
          openPreset(goal, extra = {}) {
              this.goalType = goal;
              if (extra.examName) this.examName = extra.examName;
              if (extra.degree) this.degree = extra.degree;
              if (extra.skillFocus) this.skillFocus = extra.skillFocus;
              this.createOpen = true;
          }
      }">
    @if (session('status'))
        <div class="nb-alert nb-alert--success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="nb-alert nb-alert--error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Top Greeting & Primary Action --}}
    <header class="nb-dash__head mb-0">
        <div class="space-y-1.5 min-w-0">
            <h1 class="nb-dash__title">
                {{ $activeTab === 'saved' ? 'Saved & Forked Notebooks' : 'Welcome back, ' . $firstName }}
            </h1>
            <div class="flex flex-wrap items-center gap-1.5">
                <span class="px-2.5 py-0.5 rounded-full bg-white border border-[#CFD8F2] text-[11px] font-semibold text-[#586380]">{{ $profile->preferred_language }}</span>
                <span class="px-2.5 py-0.5 rounded-full bg-white border border-[#CFD8F2] text-[11px] font-semibold text-[#586380]">{{ $profile->learning_style_label }}</span>
                <span class="px-2.5 py-0.5 rounded-full bg-white border border-[#CFD8F2] text-[11px] font-semibold text-[#586380]">{{ $profile->current_level_label }}</span>
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button type="button" class="nb-btn rounded-full" @click="welcomeOpen = true">Preferences</button>
            <button type="button" class="nb-btn nb-btn--primary rounded-full px-4" @click="createOpen = true">+ New Notebook</button>
        </div>
    </header>

    {{-- Proactive AI Mentor Check-In Card (instant DB snapshot, zero AI wait) --}}
    @if (isset($mentor))
        <section class="nb-overview-card flex flex-wrap items-center justify-between gap-4">
            <div class="space-y-1 min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="nb-badge">AI Mentor</span>
                    <span class="nb-badge nb-badge--muted">{{ $mentor['daily_minutes'] }} min/day</span>
                    @if ($mentor['streak_days'] > 0)
                        <span class="nb-badge nb-badge--muted">{{ $mentor['streak_days'] }}d streak</span>
                    @endif
                    <span class="nb-badge nb-badge--muted">{{ $mentor['readiness_percent'] }}% ready</span>
                </div>
                <p class="text-sm font-bold leading-snug">{{ $mentor['headline'] }}</p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('mentor.index') }}" class="nb-btn nb-btn--sm rounded-full">Mentor Hub</a>
                <a href="{{ $mentor['action_url'] }}" class="nb-btn nb-btn--primary nb-btn--sm rounded-full px-4">{{ $mentor['action_label'] }}</a>
            </div>
        </section>
    @endif

    {{-- Option A 70/30 Focus Hub Grid --}}
    <div class="nb-focus-grid">
        {{-- Left Column (70%): Continue Studying + My Notebooks + Community Strip --}}
        <div class="space-y-6 min-w-0">
            {{-- Continue Studying Hero Card --}}
            @if ($lastCourse && $activeTab === 'all')
                @php
                    $lastTotal = (int) $lastCourse->topics_count;
                    $lastMastered = (int) $lastCourse->mastered_topics_count;
                    $lastPct = $lastTotal > 0 ? (int) round(($lastMastered / $lastTotal) * 100) : 0;
                @endphp
                <section class="nb-resume-card">
                    <div class="min-w-0 flex-1 space-y-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-[11px] font-extrabold uppercase tracking-wider text-[#4255FF]">Continue Studying</span>
                            <span class="nb-badge">{{ $lastCourse->goal_type_label }}</span>
                        </div>
                        <h2 class="text-xl font-extrabold text-[#2E3856] truncate">{{ $lastCourse->title }}</h2>
                        <div class="max-w-sm space-y-1">
                            <div class="flex items-center justify-between text-xs font-semibold text-[#586380]">
                                <span>{{ $lastMastered }}/{{ $lastTotal }} topics · {{ (int) $lastCourse->sources_count }} sources</span>
                                <span class="text-[#2E3856]">{{ $lastPct }}%</span>
                            </div>
                            <div class="nb-progress">
                                <div class="nb-progress__bar" :style="'width: {{ $lastPct }}%'"></div>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('study.show', $lastCourse) }}" class="nb-btn nb-btn--primary rounded-full h-10 px-5 shrink-0">Resume Studio →</a>
                </section>
            @endif

            {{-- My Notebooks / Saved Section --}}
            <section class="space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-base font-extrabold text-[#2E3856]">
                        {{ $activeTab === 'saved' ? 'Forked from Community' : 'Your Notebooks' }}
                    </h2>
                    <div class="nb-pill-tabs" role="tablist" aria-label="Filter notebooks">
                        <a href="{{ route('dashboard') }}" class="nb-pill-tab {{ $activeTab === 'all' ? 'is-active' : '' }}">All</a>
                        <a href="{{ route('dashboard', ['tab' => 'saved']) }}" class="nb-pill-tab {{ $activeTab === 'saved' ? 'is-active' : '' }}">Saved / Forked</a>
                    </div>
                </div>

                <div class="nb-focus-cards">
                    @if ($courses->isEmpty())
                        <div class="sm:col-span-2 rounded-2xl bg-white border border-[#CFD8F2] p-7 space-y-5 shadow-sm">
                            <div class="flex flex-wrap items-start justify-between gap-4">
                                <div class="space-y-1.5 max-w-md">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#EEF0FF] text-[#4255FF] text-[11px] font-bold">First Step</span>
                                    <h3 class="text-xl font-extrabold text-[#2E3856]">Build your first AI Notebook</h3>
                                    <p class="text-sm text-[#586380] leading-relaxed">
                                        Add your exam name, syllabus PDF, or past paper — get cited Hinglish notes, visual concept maps, flashcards, and quick quizzes automatically.
                                    </p>
                                </div>
                                <button type="button" class="nb-btn nb-btn--primary rounded-full h-10 px-5 shrink-0" @click="createOpen = true">
                                    + Create Notebook
                                </button>
                            </div>

                            <div class="pt-4 border-t border-[#EDF0F7] space-y-2.5">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-[#7A849E]">Popular quick starts</p>
                                <div class="flex flex-wrap gap-2">
                                    <button type="button" class="px-3.5 py-1.5 rounded-full bg-[#F6F7FB] border border-[#CFD8F2] hover:border-[#4255FF] hover:bg-[#EEF0FF] text-xs font-semibold text-[#2E3856] transition" @click="openPreset('competitive_exam', { examName: 'GATE' })">GATE &amp; ESE</button>
                                    <button type="button" class="px-3.5 py-1.5 rounded-full bg-[#F6F7FB] border border-[#CFD8F2] hover:border-[#4255FF] hover:bg-[#EEF0FF] text-xs font-semibold text-[#2E3856] transition" @click="openPreset('competitive_exam', { examName: 'UPSC CSE' })">UPSC &amp; State PSC</button>
                                    <button type="button" class="px-3.5 py-1.5 rounded-full bg-[#F6F7FB] border border-[#CFD8F2] hover:border-[#4255FF] hover:bg-[#EEF0FF] text-xs font-semibold text-[#2E3856] transition" @click="openPreset('university_exam', { degree: 'B.Tech' })">B.Tech Semesters</button>
                                    <button type="button" class="px-3.5 py-1.5 rounded-full bg-[#F6F7FB] border border-[#CFD8F2] hover:border-[#4255FF] hover:bg-[#EEF0FF] text-xs font-semibold text-[#2E3856] transition" @click="openPreset('competitive_exam', { examName: 'RRB JE' })">RRB JE / SSC</button>
                                    <button type="button" class="px-3.5 py-1.5 rounded-full bg-[#F6F7FB] border border-[#CFD8F2] hover:border-[#4255FF] hover:bg-[#EEF0FF] text-xs font-semibold text-[#2E3856] transition" @click="openPreset('skill_mastery', { skillFocus: 'DSA & Algorithms' })">Python / DSA</button>
                                </div>
                            </div>
                        </div>
                    @else
                        <button type="button" class="nb-card nb-card--new" @click="createOpen = true">
                            <span class="nb-card__plus" aria-hidden="true">+</span>
                            <div>
                                <p class="font-bold text-[#2E3856]">Create New Notebook</p>
                                <p class="text-xs text-[#7A849E] mt-1">Upload PDF, syllabus, PYQ, or notes</p>
                            </div>
                        </button>
                    @endif

                    @foreach ($courses as $course)
                        @php
                            $totalTopics = (int) $course->topics_count;
                            $masteredTopics = (int) $course->mastered_topics_count;
                            $percent = $totalTopics > 0 ? (int) round(($masteredTopics / $totalTopics) * 100) : 0;
                        @endphp
                        <article class="nb-card">
                            <div class="space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="nb-badge">{{ $course->goal_type_label }}</span>
                                    <form method="POST" action="{{ route('courses.visibility', $course) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="nb-vis-pill {{ $course->isPublic() ? 'nb-vis-pill--public' : '' }}"
                                                title="Toggle Public / Private">
                                            {{ $course->isPublic() ? 'Public' : 'Private' }}
                                        </button>
                                    </form>
                                </div>

                                <div>
                                    <h3 class="text-base font-bold text-[#2E3856] leading-snug">{{ $course->title }}</h3>
                                    <p class="text-xs text-[#7A849E] mt-1">
                                        {{ $masteredTopics }}/{{ $totalTopics }} topics · {{ (int) ($course->sources_count ?? 0) }} sources
                                        @if ($course->forks_count > 0)
                                            · {{ $course->forks_count }} forks
                                        @endif
                                    </p>
                                    @if ($course->forkedFrom)
                                        <p class="text-[11px] font-semibold text-[#4255FF] mt-1 truncate">
                                            Forked from {{ $course->forkedFrom->title }}
                                        </p>
                                    @endif
                                </div>

                                <div>
                                    <div class="flex items-center justify-between text-xs font-semibold text-[#586380] mb-1">
                                        <span>Mastery</span>
                                        <span>{{ $percent }}%</span>
                                    </div>
                                    <div class="nb-progress">
                                        <div class="nb-progress__bar" :style="'width: {{ $percent }}%'"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between gap-2 pt-3 border-t border-[#EDF0F7]">
                                <a href="{{ route('study.show', $course) }}" class="nb-btn nb-btn--primary nb-btn--sm rounded-full px-3.5">Open Studio →</a>
                                <form method="POST" action="{{ route('courses.destroy', $course) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="nb-btn nb-btn--sm nb-btn--danger rounded-full">Delete</button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            {{-- Trending Public Notebooks --}}
            @if ($activeTab === 'all' && $trendingPublic->isNotEmpty())
                <section class="space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-base font-extrabold text-[#2E3856]">Trending Public Notebooks</h2>
                        <a href="{{ route('courses.explore') }}" class="text-xs font-bold text-[#4255FF] hover:underline">Explore all →</a>
                    </div>
                    <div class="nb-focus-cards">
                        @foreach ($trendingPublic as $pub)
                            <article class="nb-card">
                                <div class="space-y-2.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="nb-badge">{{ $pub->goal_type_label }}</span>
                                        <span class="nb-vis-pill nb-vis-pill--public">Public</span>
                                    </div>
                                    <div>
                                        <h3 class="text-base font-bold text-[#2E3856] leading-snug">{{ $pub->title }}</h3>
                                        <p class="text-xs text-[#7A849E] mt-1">by <strong class="text-[#586380]">{{ $pub->user?->name ?? 'Student' }}</strong></p>
                                    </div>
                                    <div class="flex flex-wrap gap-1.5">
                                        <span class="nb-badge nb-badge--muted">{{ (int) $pub->topics_count }} topics</span>
                                        <span class="nb-badge nb-badge--muted">{{ (int) $pub->sources_count }} sources</span>
                                        <span class="nb-badge nb-badge--muted">{{ (int) $pub->forks_count }} forks</span>
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('courses.fork', $pub) }}" class="pt-3 border-t border-[#EDF0F7]">
                                    @csrf
                                    <button type="submit" class="nb-btn nb-btn--primary nb-btn--sm rounded-full w-full">Fork to My Notebooks</button>
                                </form>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        {{-- Sticky Right Rail (30%): Daily Readiness + Quick Upload + Explore --}}
        <aside class="nb-focus-rail" aria-label="Study summary and shortcuts">
            <div class="nb-rail-card">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-sm font-extrabold text-[#2E3856]">Study Readiness</h2>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#EEF0FF] text-[#4255FF] text-[11px] font-bold">
                        {{ $profile->daily_study_minutes }} min / day
                    </span>
                </div>

                <div class="nb-rail-stats">
                    <div class="nb-rail-stat">
                        <p class="text-[11px] font-semibold text-[#7A849E]">Notebooks</p>
                        <p class="text-xl font-extrabold text-[#2E3856] mt-0.5">{{ $metrics['course_count'] }}</p>
                    </div>
                    <div class="nb-rail-stat">
                        <p class="text-[11px] font-semibold text-[#7A849E]">Saved</p>
                        <p class="text-xl font-extrabold text-[#D97706] mt-0.5">{{ $metrics['saved_count'] }}</p>
                    </div>
                    <div class="nb-rail-stat">
                        <p class="text-[11px] font-semibold text-[#7A849E]">Mastered</p>
                        <p class="text-xl font-extrabold text-[#10B981] mt-0.5">{{ $metrics['mastered_topics'] }}/{{ $metrics['total_topics'] }}</p>
                    </div>
                    <div class="nb-rail-stat">
                        <p class="text-[11px] font-semibold text-[#7A849E]">Quiz Score</p>
                        <p class="text-xl font-extrabold text-[#4255FF] mt-0.5">{{ $metrics['accuracy'] }}%</p>
                    </div>
                </div>
            </div>

            <div class="nb-rail-card nb-rail-card--tint">
                <div class="space-y-1">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-[#4255FF]">Quick Upload</p>
                    <h3 class="text-base font-extrabold text-[#2E3856]">Drop a Syllabus or PYQ PDF</h3>
                    <p class="text-xs text-[#586380] leading-relaxed">Generate topic priorities, visual maps, flashcards, and quick quizzes in minutes.</p>
                </div>
                <button type="button" class="nb-btn nb-btn--primary rounded-full w-full h-10" @click="createOpen = true">
                    + Upload &amp; Build Notebook
                </button>
            </div>

            <div class="nb-rail-card">
                <div class="space-y-1">
                    <h3 class="text-sm font-extrabold text-[#2E3856]">Community Library</h3>
                    <p class="text-xs text-[#586380]">Copy ready-made exam notebooks shared by other learners.</p>
                </div>
                <a href="{{ route('courses.explore') }}" class="nb-btn rounded-full w-full justify-center">
                    Explore Public Notebooks →
                </a>
            </div>
        </aside>
    </div>

    {{-- 1-Screen Welcome / Preferences Modal --}}
    <div x-show="welcomeOpen" x-cloak class="nb-modal-backdrop" @click.self="welcomeOpen = false">
        <div class="nb-modal" role="dialog" aria-modal="true" aria-labelledby="nb-welcome-title">
            <div class="flex items-center justify-between gap-3 mb-4">
                <div>
                    <h2 id="nb-welcome-title" class="text-lg font-extrabold text-[#2E3856]">Personalize Your AI Professor</h2>
                    <p class="text-xs text-[#7A849E]">Quick 1-screen setup — update anytime from Settings.</p>
                </div>
                <button type="button" class="nb-btn nb-btn--sm rounded-full" @click="welcomeOpen = false">Close</button>
            </div>

            <form method="POST" action="{{ route('onboarding.store') }}" class="space-y-4">
                @csrf
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="wl_lang" class="nb-label">Teaching Language</label>
                        <select id="wl_lang" name="preferred_language" class="nb-select" required>
                            @foreach ($languages as $lang)
                                <option value="{{ $lang }}" @selected($profile->preferred_language === $lang)>{{ $lang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="wl_level" class="nb-label">Current Level</label>
                        <select id="wl_level" name="current_level" class="nb-select" required>
                            @foreach ($levels as $val => $lbl)
                                <option value="{{ $val }}" @selected($profile->current_level === $val)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="wl_style" class="nb-label">Learning Style</label>
                        <select id="wl_style" name="learning_style" class="nb-select" required>
                            @foreach ($styles as $val => $lbl)
                                <option value="{{ $val }}" @selected($profile->learning_style === $val)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="wl_mins" class="nb-label">Daily Study Minutes</label>
                        <input id="wl_mins" name="daily_study_minutes" type="number" min="10" max="480" value="{{ $profile->daily_study_minutes }}" class="nb-input" required>
                    </div>
                </div>

                <div>
                    <label for="wl_key" class="nb-label">Personal Gemini API Key <span class="font-normal text-[#7A849E]">(optional, encrypted)</span></label>
                    <input id="wl_key" name="custom_gemini_key" type="password" placeholder="Leave blank to use platform key" class="nb-input">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-[#EDF0F7]">
                    <button type="button" class="nb-btn rounded-full" @click="welcomeOpen = false">Skip</button>
                    <button type="submit" class="nb-btn nb-btn--primary rounded-full">Save Preferences →</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Dynamic Create New Notebook Modal (Goal Pills + University/Branch/Semester + Private/Public Toggle + PDF Dropzones) --}}
    <div x-show="createOpen" x-cloak class="nb-modal-backdrop" @click.self="createOpen = false" @keydown.escape.window="createOpen = false">
        <div class="nb-modal nb-modal--wide" role="dialog" aria-modal="true" aria-labelledby="nb-create-title">
            <div class="flex items-center justify-between gap-3 mb-4">
                <div>
                    <h2 id="nb-create-title" class="text-lg font-extrabold text-[#2E3856]">Create New Notebook</h2>
                    <p class="text-xs text-[#7A849E]">Pick your goal to tailor syllabus structure, PYQs, and notes.</p>
                </div>
                <button type="button" class="nb-btn nb-btn--sm rounded-full" @click="createOpen = false">Close</button>
            </div>

            @if ($errors->any())
                <div class="nb-alert nb-alert--error mb-4 text-xs">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST"
                  action="{{ route('courses.store') }}"
                  enctype="multipart/form-data"
                  class="space-y-4"
                  @submit="submitting = true">
                @csrf

                <input type="hidden" name="goal_type" :value="goalType">
                <input type="hidden" name="visibility" :value="visibility">

                {{-- Goal Type Pills --}}
                <div class="space-y-1.5">
                    <span class="nb-label">What are you preparing for?</span>
                    <div class="nb-goal-pills">
                        <button type="button" class="nb-goal-pill" :class="goalType === 'university_exam' ? 'is-active' : ''" @click="goalType = 'university_exam'">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
                            <span>University Exam</span>
                        </button>
                        <button type="button" class="nb-goal-pill" :class="goalType === 'competitive_exam' ? 'is-active' : ''" @click="goalType = 'competitive_exam'">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"></path><path d="M2 17l10 5 10-5"></path></svg>
                            <span>Competitive Exam</span>
                        </button>
                        <button type="button" class="nb-goal-pill" :class="goalType === 'skill_mastery' ? 'is-active' : ''" @click="goalType = 'skill_mastery'">
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
                            <span>Skill Mastery</span>
                        </button>
                    </div>
                </div>

                {{-- Dynamic Fields: University Exam --}}
                <div x-show="goalType === 'university_exam'" class="space-y-3 p-3.5 rounded-xl bg-[#F6F7FB] border border-[#DCE3F5]">
                    <div class="grid gap-3 sm:grid-cols-3">
                        <div>
                            <label for="nb_degree" class="nb-label">Degree</label>
                            <select id="nb_degree" name="degree" x-model="degree" class="nb-select" :disabled="goalType !== 'university_exam'">
                                <option value="B.Tech">B.Tech</option>
                                <option value="M.Tech">M.Tech</option>
                                <option value="BCA">BCA</option>
                                <option value="MCA">MCA</option>
                                <option value="B.Sc">B.Sc</option>
                                <option value="MBA">MBA</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label for="nb_branch" class="nb-label">Branch / Stream</label>
                            <select id="nb_branch" name="branch" x-model="branch" class="nb-select" :disabled="goalType !== 'university_exam'">
                                <option value="CSE">CSE</option>
                                <option value="IT">IT</option>
                                <option value="ECE">ECE</option>
                                <option value="EE">EE</option>
                                <option value="ME">ME</option>
                                <option value="Civil">Civil</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label for="nb_semester" class="nb-label">Semester *</label>
                            <select id="nb_semester" name="semester" x-model="semester" class="nb-select" :disabled="goalType !== 'university_exam'" :required="goalType === 'university_exam'">
                                @for ($s = 1; $s <= 8; $s++)
                                    <option value="Sem {{ $s }}">Sem {{ $s }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="nb_uni_select" class="nb-label">University</label>
                            <select id="nb_uni_select" x-model="uniChoice" class="nb-select" @change="if (uniChoice !== 'Other') uniCustom = uniChoice; else uniCustom = ''">
                                <option value="">Select university…</option>
                                <option value="RTU Kota">RTU Kota</option>
                                <option value="MBM University Jodhpur">MBM University Jodhpur</option>
                                <option value="AKTU">AKTU</option>
                                <option value="VTU">VTU</option>
                                <option value="Anna University">Anna University</option>
                                <option value="Mumbai University">Mumbai University</option>
                                <option value="SPPU Pune">SPPU Pune</option>
                                <option value="Other">Other (type your own)</option>
                            </select>
                        </div>
                        <div>
                            <label for="nb_university" class="nb-label" x-text="uniChoice === 'Other' ? 'Write your University name' : 'Selected / Custom University'"></label>
                            <input id="nb_university"
                                   name="university"
                                   type="text"
                                   x-model="uniCustom"
                                   :disabled="goalType !== 'university_exam'"
                                   placeholder="e.g., MBM University, Jodhpur"
                                   class="nb-input">
                        </div>
                    </div>
                </div>

                {{-- Dynamic Fields: Competitive Exam --}}
                <div x-show="goalType === 'competitive_exam'" x-cloak class="grid gap-3 sm:grid-cols-3 p-3.5 rounded-xl bg-[#F6F7FB] border border-[#DCE3F5]">
                    <div>
                        <label for="nb_exam_name" class="nb-label">Exam</label>
                        <select id="nb_exam_name" name="exam_name" x-model="examName" class="nb-select" :disabled="goalType !== 'competitive_exam'">
                            <option value="GATE">GATE</option>
                            <option value="ESE">ESE</option>
                            <option value="RRB JE">RRB JE</option>
                            <option value="SSC CGL">SSC CGL</option>
                            <option value="UPSC CSE">UPSC CSE</option>
                            <option value="Banking">Banking (IBPS/SBI)</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label for="nb_comp_branch" class="nb-label">Paper / Branch</label>
                        <input id="nb_comp_branch" name="branch" type="text" x-model="branch" :disabled="goalType !== 'competitive_exam'" placeholder="e.g., CS, ME, GS" class="nb-input">
                    </div>
                    <div>
                        <label for="nb_target_year" class="nb-label">Target Year</label>
                        <select id="nb_target_year" name="target_year" x-model="targetYear" class="nb-select" :disabled="goalType !== 'competitive_exam'">
                            <option value="2026">2026</option>
                            <option value="2027">2027</option>
                            <option value="2028">2028</option>
                        </select>
                    </div>
                </div>

                {{-- Dynamic Fields: Skill Mastery --}}
                <div x-show="goalType === 'skill_mastery'" x-cloak class="grid gap-3 sm:grid-cols-2 p-3.5 rounded-xl bg-[#F6F7FB] border border-[#DCE3F5]">
                    <div>
                        <label for="nb_skill_focus" class="nb-label">Skill Focus</label>
                        <select id="nb_skill_focus" name="skill_focus" x-model="skillFocus" class="nb-select" :disabled="goalType !== 'skill_mastery'">
                            <option value="DSA & Algorithms">DSA &amp; Algorithms</option>
                            <option value="Full-Stack Web">Full-Stack Web</option>
                            <option value="AI / ML">AI / ML</option>
                            <option value="Data Science">Data Science</option>
                            <option value="Cloud & DevOps">Cloud &amp; DevOps</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label for="nb_skill_level" class="nb-label">Target Level</label>
                        <select id="nb_skill_level" name="skill_level" x-model="skillLevel" class="nb-select" :disabled="goalType !== 'skill_mastery'">
                            <option value="Beginner">Beginner</option>
                            <option value="Intermediate">Intermediate</option>
                            <option value="Advanced">Advanced</option>
                        </select>
                    </div>
                </div>

                {{-- Subject / Notebook Title --}}
                <div>
                    <label for="nb_title" class="nb-label">Subject or Notebook Title *</label>
                    <input id="nb_title"
                           name="title"
                           type="text"
                           value="{{ old('title') }}"
                           :placeholder="goalType === 'university_exam' ? 'e.g., Operating Systems Sem 4' : (goalType === 'competitive_exam' ? 'e.g., GATE CS 2027 — Full Syllabus' : 'e.g., Python & DSA Interview Prep')"
                           class="nb-input"
                           required>
                </div>

                {{-- Clean Dashed PDF Dropzones --}}
                <div class="grid gap-3 sm:grid-cols-2">
                    <label class="nb-pdf-drop">
                        <input id="nb_syllabus_pdf" name="syllabus_pdf" type="file" accept="application/pdf" @change="syllabusFile = $event.target.files[0]?.name || ''">
                        <span class="w-9 h-9 rounded-lg bg-[#EEF0FF] text-[#4255FF] grid place-items-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                        </span>
                        <span class="min-w-0">
                            <span class="block text-xs font-bold text-[#2E3856]">Syllabus PDF</span>
                            <span class="block text-[11px] text-[#7A849E] truncate" x-text="syllabusFile || 'Optional · click to upload'"></span>
                        </span>
                    </label>

                    <label class="nb-pdf-drop">
                        <input id="nb_past_paper_pdf" name="past_paper_pdf" type="file" accept="application/pdf" @change="pyqFile = $event.target.files[0]?.name || ''">
                        <span class="w-9 h-9 rounded-lg bg-[#FFFBEB] text-[#D97706] grid place-items-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                        </span>
                        <span class="min-w-0">
                            <span class="block text-xs font-bold text-[#2E3856]">Past Paper / PYQ PDF</span>
                            <span class="block text-[11px] text-[#7A849E] truncate" x-text="pyqFile || 'Optional · click to upload'"></span>
                        </span>
                    </label>
                </div>

                {{-- Footer: Visibility Pill Toggle + Submit --}}
                <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-[#EDF0F7]">
                    <div class="nb-pill-tabs" role="group" aria-label="Notebook visibility">
                        <button type="button" class="nb-pill-tab" :class="visibility === 'private' ? 'is-active' : ''" @click="visibility = 'private'">Private</button>
                        <button type="button" class="nb-pill-tab" :class="visibility === 'public' ? 'is-active' : ''" @click="visibility = 'public'">Public</button>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" class="nb-btn rounded-full" @click="createOpen = false">Cancel</button>
                        <button type="submit" class="nb-btn nb-btn--primary rounded-full px-5" :disabled="submitting">
                            <span x-show="!submitting">Create &amp; Open Studio →</span>
                            <span x-show="submitting" x-cloak>Building Roadmap…</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection
{{-- END: dashboard.blade.php --}}
