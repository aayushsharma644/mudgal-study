{{-- START: onboarding/setup.blade.php - Distraction-free NotebookLM-style 3-tap onboarding (only logo in topbar, zero extra buttons/tabs) --}}
@extends('layouts.app-notebook', ['minimalChrome' => true])

@section('title', 'Quick Setup — Mudgal-Study')

@section('content')
@php
    $initialOnboarding = [
        'mission' => 'competitive_exam',
        'goalTitle' => '',
        'language' => old('preferred_language', $profile?->preferred_language ?? 'Hinglish'),
        'style' => old('learning_style', $profile?->learning_style ?? 'visual_diagrams'),
        'level' => old('current_level', $profile?->current_level ?? 'beginner'),
        'dailyMinutes' => (int) old('daily_study_minutes', $profile?->daily_study_minutes ?? 30),
    ];
@endphp

<main class="nb-onboard-wrap">
    <form method="POST"
          action="{{ route('onboarding.store') }}"
          class="ob-shell"
          x-data="onboardingFlow(@js($initialOnboarding))">
        @csrf

        {{-- Hidden form fields synced to OnboardingController::store() --}}
        <input type="hidden" name="preferred_language" :value="language">
        <input type="hidden" name="learning_style" :value="style">
        <input type="hidden" name="current_level" :value="level">
        <input type="hidden" name="daily_study_minutes" :value="dailyMinutes">
        <input type="hidden" name="exam_name" :value="computedExamName">
        <input type="hidden" name="subject_name" :value="computedSubjectName">
        <input type="hidden" name="syllabus_text" :value="syllabusNote">
        <input type="hidden" name="pyq_text" :value="pyqNote">

        @if ($errors->any())
            <div class="mb-5 p-3 rounded-xl bg-[#FEF2F2] border border-[#FECACA] text-[#B43F2E] text-sm">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Top Progress Bar --}}
        <div class="ob-progress">
            <div class="ob-progress__track">
                <div class="ob-progress__fill" :style="'width: ' + progressPercent + '%'"></div>
            </div>
            <span class="ob-progress__label" x-text="'Step ' + step + ' of 3'"></span>
        </div>

        {{-- STEP 1: Mission Tap Cards --}}
        <section x-show="step === 1" class="ob-step">
            <h1 class="ob-title">What’s your study mission?</h1>
            <p class="ob-subtitle">Pick one to personalize your workspace in 15 seconds.</p>

            <div class="ob-mission-grid">
                <button type="button" class="ob-mission-card" :class="mission === 'competitive_exam' ? 'is-selected' : ''" @click="pickMission('competitive_exam')">
                    <span class="ob-mission-icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path>
                            <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path>
                            <path d="M4 22h16"></path>
                            <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"></path>
                            <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"></path>
                            <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"></path>
                        </svg>
                    </span>
                    <span class="ob-mission-card__title">Crack an Exam</span>
                    <span class="ob-mission-card__desc">GATE, RRB JE, UPSC, SSC & competitive tests.</span>
                </button>

                <button type="button" class="ob-mission-card" :class="mission === 'university_exam' ? 'is-selected' : ''" @click="pickMission('university_exam')">
                    <span class="ob-mission-icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                        </svg>
                    </span>
                    <span class="ob-mission-card__title">College Exams</span>
                    <span class="ob-mission-card__desc">B.Tech, M.Tech & semester subject prep.</span>
                </button>

                <button type="button" class="ob-mission-card" :class="mission === 'skill_mastery' ? 'is-selected' : ''" @click="pickMission('skill_mastery')">
                    <span class="ob-mission-icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="16 18 22 12 16 6"></polyline>
                            <polyline points="8 6 2 12 8 18"></polyline>
                        </svg>
                    </span>
                    <span class="ob-mission-card__title">Learn a Skill</span>
                    <span class="ob-mission-card__desc">Laravel, Python, DSA, AI & career growth.</span>
                </button>
            </div>

            @if (isset($existingCourses) && $existingCourses->isNotEmpty())
                <div class="ob-resume-bar">
                    <span class="ob-resume-bar__title">Already studying? Resume an existing notebook:</span>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($existingCourses as $course)
                            <a href="{{ route('study.show', $course) }}" class="ob-resume-chip">
                                <span>{{ $course->title }}</span>
                                <span aria-hidden="true">→</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        {{-- STEP 2: Smart Cascading Sub-Selectors (Degree/Stream/REQUIRED Semester, Exam/Paper, or Domain/Skill) --}}
        <section x-show="step === 2" x-cloak class="ob-step space-y-5">
            <div>
                <h1 class="ob-title" x-text="mission === 'university_exam' ? 'Tell us your degree & semester' : (mission === 'competitive_exam' ? 'Pick your target exam & paper' : 'Pick your skill track')"></h1>
                <p class="ob-subtitle">Tap to build your personalized study target—no long typing needed.</p>
            </div>

            {{-- Live Selected Summary Badge --}}
            <div x-show="computedGoalSummary" x-cloak class="ob-summary-pill">
                <span x-text="computedGoalSummary"></span>
            </div>

            {{-- A) COLLEGE EXAMS: University + Degree + Stream/Branch + REQUIRED Semester + Subject --}}
            <div x-show="mission === 'university_exam'" class="space-y-4">
                <div class="ob-group">
                    <span class="ob-group__label">University / Board <span class="ob-req">Required</span></span>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="uni in universities" :key="uni">
                            <button type="button" class="ob-chip" :class="university === uni ? 'is-active' : ''" @click="university = uni; if (uni !== 'Autonomous / Other') customUniversity = ''" x-text="uni"></button>
                        </template>
                    </div>
                    <input type="text"
                           x-show="university === 'Autonomous / Other'"
                           x-cloak
                           x-model="customUniversity"
                           placeholder="Type your university name (e.g., BPUT, MAKAUT, Kurukshetra University)..."
                           class="ob-goal-input mt-2">
                </div>

                <div class="ob-group">
                    <span class="ob-group__label">Degree <span class="ob-req">Required</span></span>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="deg in degrees" :key="deg">
                            <button type="button" class="ob-chip" :class="degree === deg ? 'is-active' : ''" @click="pickDegree(deg)" x-text="deg"></button>
                        </template>
                    </div>
                    <input type="text"
                           x-show="degree === 'Other'"
                           x-cloak
                           x-model="customDegree"
                           placeholder="Type your degree (e.g., B.Pharm, BBA, Diploma)..."
                           class="ob-goal-input mt-2">
                </div>

                <div class="ob-group">
                    <span class="ob-group__label">Stream / Branch <span class="ob-req">Required</span></span>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="br in branches" :key="br">
                            <button type="button" class="ob-chip" :class="branch === br ? 'is-active' : ''" @click="pickBranch(br)" x-text="br"></button>
                        </template>
                    </div>
                    <input type="text"
                           x-show="branch === 'Other'"
                           x-cloak
                           x-model="customBranch"
                           placeholder="Type your stream / branch (e.g., Chemical Engg, Biotechnology)..."
                           class="ob-goal-input mt-2">
                </div>

                <div class="ob-group" x-show="degree" x-cloak>
                    <span class="ob-group__label">Semester <span class="ob-req">Required</span></span>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="sem in availableSemesters" :key="sem">
                            <button type="button" class="ob-chip" :class="semester === sem ? 'is-active' : ''" @click="semester = sem" x-text="sem"></button>
                        </template>
                    </div>
                </div>

                <div class="ob-group" x-show="branch" x-cloak>
                    <span class="ob-group__label">Subject / Focus Topic <span class="text-xs font-normal text-[#64748B]">(Optional quick pick)</span></span>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="sub in availableSubjects" :key="sub">
                            <button type="button" class="ob-chip" :class="goalTitle === sub ? 'is-active' : ''" @click="goalTitle = sub" x-text="sub"></button>
                        </template>
                    </div>
                </div>

                <input type="text" x-model="goalTitle" placeholder="Or type a custom subject name (e.g., Compiler Design)..." class="ob-goal-input">
            </div>

            {{-- B) COMPETITIVE EXAM: Category + Paper/Branch + Optional Focus Subject --}}
            <div x-show="mission === 'competitive_exam'" x-cloak class="space-y-4">
                <div class="ob-group">
                    <span class="ob-group__label">Exam Category <span class="ob-req">Required</span></span>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="cat in examCategories" :key="cat">
                            <button type="button" class="ob-chip" :class="examCategory === cat ? 'is-active' : ''" @click="pickExamCategory(cat)" x-text="cat"></button>
                        </template>
                    </div>
                </div>

                <div class="ob-group" x-show="examCategory" x-cloak>
                    <span class="ob-group__label">Paper / Branch <span class="ob-req">Required</span></span>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="p in availablePapers" :key="p">
                            <button type="button" class="ob-chip" :class="examPaper === p ? 'is-active' : ''" @click="examPaper = p" x-text="p"></button>
                        </template>
                    </div>
                </div>

                <input type="text" x-model="goalTitle" placeholder="Optional: specific topic or year (e.g., 2027 Prelims)" class="ob-goal-input">
            </div>

            {{-- C) LEARN A SKILL: Domain + Focus Skill --}}
            <div x-show="mission === 'skill_mastery'" x-cloak class="space-y-4">
                <div class="ob-group">
                    <span class="ob-group__label">Track / Domain <span class="ob-req">Required</span></span>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="dom in skillDomains" :key="dom">
                            <button type="button" class="ob-chip" :class="skillDomain === dom ? 'is-active' : ''" @click="pickSkillDomain(dom)" x-text="dom"></button>
                        </template>
                    </div>
                </div>

                <div class="ob-group" x-show="skillDomain" x-cloak>
                    <span class="ob-group__label">Focus Skill <span class="ob-req">Required</span></span>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="sk in availableSkillFocuses" :key="sk">
                            <button type="button" class="ob-chip" :class="skillFocus === sk ? 'is-active' : ''" @click="skillFocus = sk; goalTitle = sk" x-text="sk"></button>
                        </template>
                    </div>
                </div>

                <input type="text" x-model="goalTitle" placeholder="Or type any custom skill (e.g., FastAPI + Gemini)..." class="ob-goal-input">
            </div>

            <p x-show="!canContinueStep2 && step2MissingHint" x-cloak class="ob-hint" x-text="step2MissingHint"></p>

            {{-- Optional Syllabus & PYQ Paste Drawer (Auto-saved as active CourseContext) --}}
            <div class="pt-3 border-t border-[#E2E8F0] space-y-3">
                <button type="button" class="text-xs font-bold text-[#1D4ED8] hover:underline" @click="showOptionalDocs = !showOptionalDocs">
                    <span x-show="!showOptionalDocs">+ Paste Syllabus or Last Year Paper (Optional)</span>
                    <span x-show="showOptionalDocs" x-cloak>− Hide Syllabus / PYQ paste boxes</span>
                </button>
                <div x-show="showOptionalDocs" x-cloak class="grid gap-3 sm:grid-cols-2">
                    <textarea rows="3" x-model="syllabusNote" placeholder="Paste syllabus units here..." class="ob-goal-input text-sm"></textarea>
                    <textarea rows="3" x-model="pyqNote" placeholder="Paste previous year questions here..." class="ob-goal-input text-sm"></textarea>
                </div>
            </div>
        </section>

        {{-- STEP 3: Study Vibe & Instant AI Tip Spark --}}
        <section x-show="step === 3" x-cloak class="ob-step space-y-6">
            <div>
                <h1 class="ob-title">Pick your study vibe</h1>
                <p class="ob-subtitle">Your AI Professor adapts every lesson & quiz to these choices.</p>
            </div>

            {{-- Language Picker --}}
            <div class="space-y-2.5">
                <p class="text-sm font-bold text-[#0F172A]">Teaching Language <span class="text-xs font-normal text-[#64748B]">(technical terms stay in English)</span></p>
                @php
                    $quickLanguages = ['Hinglish', 'Hindi', 'English', 'Tamil'];
                    $extraLanguages = array_values(array_diff($languages, $quickLanguages));
                @endphp
                <div class="flex flex-wrap items-center gap-2">
                    @foreach ($quickLanguages as $quickLang)
                        <button type="button"
                                class="ob-chip"
                                :class="language === '{{ $quickLang }}' ? 'is-active' : ''"
                                @click="language = '{{ $quickLang }}'">{{ $quickLang }}</button>
                    @endforeach
                    <select x-model="language" aria-label="More languages" class="ob-lang-select">
                        <option value="" disabled>More languages…</option>
                        @foreach ($extraLanguages as $lang)
                            <option value="{{ $lang }}">{{ $lang }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Daily Pace --}}
            <div class="space-y-2.5">
                <p class="text-sm font-bold text-[#0F172A]">Daily Study Pace</p>
                <div class="ob-pace-grid">
                    <button type="button" class="ob-pace-card" :class="dailyMinutes === 15 ? 'is-active' : ''" @click="dailyMinutes = 15">
                        <p class="font-extrabold text-base text-[#0F172A]">15 min</p>
                        <p class="text-xs text-[#64748B]">Light Streak</p>
                    </button>
                    <button type="button" class="ob-pace-card" :class="dailyMinutes === 30 ? 'is-active' : ''" @click="dailyMinutes = 30">
                        <p class="font-extrabold text-base text-[#0F172A]">30 min</p>
                        <p class="text-xs text-[#64748B]">Steady Daily</p>
                    </button>
                    <button type="button" class="ob-pace-card" :class="dailyMinutes === 60 ? 'is-active' : ''" @click="dailyMinutes = 60">
                        <p class="font-extrabold text-base text-[#0F172A]">60 min</p>
                        <p class="text-xs text-[#64748B]">Serious Prep</p>
                    </button>
                </div>
            </div>

            {{-- Teaching Style --}}
            <div class="space-y-2.5">
                <p class="text-sm font-bold text-[#0F172A]">Preferred Style</p>
                <div class="flex flex-wrap gap-2">
                    @foreach ($styles as $styleKey => $styleLabel)
                        <button type="button"
                                class="ob-chip"
                                :class="style === '{{ $styleKey }}' ? 'is-active' : ''"
                                @click="style = '{{ $styleKey }}'">{{ $styleLabel }}</button>
                    @endforeach
                </div>
            </div>

            {{-- Live Spark Preview --}}
            <div class="ob-spark-box" x-text="currentSparkTip"></div>
        </section>

        {{-- Bottom Step Navigation --}}
        <div class="ob-footer-nav">
            <button type="button" class="nb-btn" x-show="step > 1" x-cloak @click="prevStep()">← Back</button>
            <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-[#64748B] hover:text-[#1D4ED8]" x-show="step === 1">Skip for now</a>

            <button type="button" class="nb-btn nb-btn--primary ml-auto" x-show="step < 3" :disabled="step === 2 && !canContinueStep2" @click="nextStep()">Continue →</button>
            <button type="submit" class="nb-btn nb-btn--primary ml-auto" x-show="step === 3" x-cloak>Launch My Notebook Studio →</button>
        </div>
    </form>
</main>
@endsection
{{-- END: onboarding/setup.blade.php --}}
