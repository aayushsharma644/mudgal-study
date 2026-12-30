{{-- START: public/home.blade.php - Crisp Compact Option A Homepage (Split Hero -> Live Sandbox -> 2x2 Notebook Studio -> Contained CTA Card) --}}
@extends('layouts.public')

@section('title', 'Mudgal-Study — What are you studying today?')

@section('content')
<div x-data="edtechLanding()">
    @include('partials.site-header')

    {{-- START: Compact Split Hero (<= 620px desktop, photo & search both above the fold) --}}
    <section class="qz-hero">
        <div class="ed-container qz-hero-grid">
            <div class="qz-hero__inner">
                <h1 class="qz-hero__title">What are you studying today?</h1>
                <p class="qz-hero__sub">
                    Upload your syllabus, PYQs, or notes. Get Hinglish answers, visual maps, flashcards, and quick quizzes.
                </p>

                <form method="GET" action="{{ route('courses.explore') }}" class="qz-search" role="search">
                    <label for="qz-hero-search" class="sr-only">Search exams, subjects, or notebooks</label>
                    <svg class="qz-search__icon w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input id="qz-hero-search"
                           type="search"
                           name="q"
                           placeholder="Search exams or topics..."
                           class="qz-search__input">
                    <button type="submit" class="qz-search__btn">Search</button>
                </form>

                <div class="qz-pills" aria-label="Quick exam links">
                    <a href="{{ route('exams.show', 'gate-ese') }}" class="qz-pill">
                        <svg class="w-3.5 h-3.5 text-[#4255FF]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2L2 7l10 5 10-5-10-5z"></path><path d="M2 17l10 5 10-5"></path></svg>
                        GATE &amp; ESE
                    </a>
                    <a href="{{ route('exams.show', 'rrb-je') }}" class="qz-pill">
                        <svg class="w-3.5 h-3.5 text-[#4255FF]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="3" width="16" height="16" rx="2"></rect><path d="M4 11h16"></path></svg>
                        RRB JE
                    </a>
                    <a href="{{ route('exams.show', 'ssc-banking') }}" class="qz-pill">
                        <svg class="w-3.5 h-3.5 text-[#4255FF]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                        SSC &amp; Banking
                    </a>
                    <a href="{{ route('exams.show', 'upsc-psc') }}" class="qz-pill">
                        <svg class="w-3.5 h-3.5 text-[#4255FF]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18"></path><path d="M5 21V7l7-4 7 4v14"></path></svg>
                        UPSC &amp; PSC
                    </a>
                    <a href="{{ route('exams.show', 'college') }}" class="qz-pill">
                        <svg class="w-3.5 h-3.5 text-[#4255FF]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
                        B.Tech / M.Tech
                    </a>
                    <a href="{{ route('exams.show', 'tech-skills') }}" class="qz-pill">
                        <svg class="w-3.5 h-3.5 text-[#4255FF]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
                        Tech &amp; AI
                    </a>
                </div>
            </div>

            {{-- Clean 16:10 Rounded Hero Study Photo (Eager Loaded, No Overlapping Pills) --}}
            <div class="qz-hero-showcase">
                <div class="qz-hero-showcase__media">
                    <img src="{{ asset('images/hero-study-desk.jpg') }}"
                         alt="Indian exam aspirant studying with laptop and handwritten notes"
                         loading="eager"
                         decoding="sync"
                         class="qz-hero-showcase__img">
                </div>
            </div>
        </div>
    </section>
    {{-- END: Compact Split Hero --}}

    {{-- START: Interactive "Try Before Signup" Mini AI Sandbox --}}
    <section id="live-sandbox" class="py-12 bg-[#FFFFFF] border-b border-[#E2E7F0]">
        <div class="ed-container space-y-5">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="ed-pill-indigo">No Signup Needed</span>
                    <h2 class="ed-display text-2xl sm:text-3xl font-extrabold text-[#2E3856] mt-2">Try your AI Professor right now</h2>
                    <p class="text-sm text-[#586380] mt-1">Pick a sample exam topic to test the live concept map, Hinglish notes, and quick quiz.</p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <template x-for="(sample, idx) in samples" :key="sample.key">
                        <button type="button"
                                class="ed-chip"
                                :class="activeSample === idx ? 'is-active' : ''"
                                @click="selectSample(idx)"
                                x-text="sample.label"></button>
                    </template>
                </div>
            </div>

            <div class="rounded-2xl bg-white border border-[#CFD8F2] shadow-sm overflow-hidden">
                {{-- Sandbox Header & Tabs --}}
                <div class="px-5 py-4 border-b border-[#E2E7F0] flex flex-wrap items-center justify-between gap-3 bg-[#F6F7FB]">
                    <h3 class="ed-display text-lg font-extrabold text-[#2E3856]" x-text="current.title"></h3>

                    <div class="flex flex-wrap items-center gap-2">
                        <div class="inline-flex p-1 rounded-full bg-white border border-[#E2E7F0]">
                            <button type="button" class="px-3.5 py-1 rounded-full text-xs font-bold transition"
                                    :class="previewTab === 'diagram' ? 'bg-[#2E3856] text-white' : 'text-[#586380]'"
                                    @click="setTab('diagram')">Concept Map</button>
                            <button type="button" class="px-3.5 py-1 rounded-full text-xs font-bold transition"
                                    :class="previewTab === 'lesson' ? 'bg-[#2E3856] text-white' : 'text-[#586380]'"
                                    @click="setTab('lesson')">Notes</button>
                            <button type="button" class="px-3.5 py-1 rounded-full text-xs font-bold transition"
                                    :class="previewTab === 'quiz' ? 'bg-[#2E3856] text-white' : 'text-[#586380]'"
                                    @click="setTab('quiz')">Quick Quiz</button>
                        </div>

                        <div x-show="previewTab === 'lesson'" x-cloak class="inline-flex p-1 rounded-full bg-[#EEF0FF] border border-[#D4DAFF]">
                            <button type="button" class="px-3 py-1 rounded-full text-xs font-bold transition"
                                    :class="previewLang === 'hinglish' ? 'bg-[#4255FF] text-white' : 'text-[#2F3EC2]'"
                                    @click="previewLang = 'hinglish'">Hinglish</button>
                            <button type="button" class="px-3 py-1 rounded-full text-xs font-bold transition"
                                    :class="previewLang === 'english' ? 'bg-[#4255FF] text-white' : 'text-[#2F3EC2]'"
                                    @click="previewLang = 'english'">English</button>
                        </div>
                    </div>
                </div>

                {{-- Sandbox Body --}}
                <div class="p-5 sm:p-6">
                    <div x-show="previewTab === 'diagram'" class="qz-sandbox-split">
                        <div class="qz-sandbox-diagram" x-ref="sandboxDiagram"></div>
                        <aside class="qz-sandbox-side">
                            <div class="space-y-2.5">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white border border-[#CFD8F2] text-[11px] font-bold text-[#4255FF]">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                                    Hinglish Key Takeaway
                                </span>
                                <p class="text-sm leading-relaxed text-[#2E3856] font-medium" x-text="current.hinglish"></p>
                            </div>
                            <div class="space-y-3 pt-3 border-t border-[#D5DDF2]">
                                <p class="text-xs font-semibold text-[#2F3EC2]" x-text="current.hookHinglish"></p>
                                <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] font-semibold text-[#586380]">
                                    <span x-text="current.citation"></span>
                                    <button type="button" class="px-3 py-1.5 rounded-full bg-[#4255FF] text-white font-bold hover:bg-[#3444D9] transition" @click="setTab('quiz')">Try Quiz →</button>
                                </div>
                            </div>
                        </aside>
                    </div>

                    <div x-show="previewTab === 'lesson'" x-cloak class="max-w-3xl space-y-4">
                        <p class="text-base leading-relaxed text-[#2E3856]" x-text="previewLang === 'hinglish' ? current.hinglish : current.english"></p>
                        <div class="p-4 rounded-xl bg-[#EEF0FF] border border-[#CFD8F2] text-sm font-medium text-[#2F3EC2]" x-text="previewLang === 'hinglish' ? current.hookHinglish : current.hookEnglish"></div>
                    </div>

                    <div x-show="previewTab === 'quiz'" x-cloak class="max-w-2xl space-y-4">
                        <p class="text-base font-bold text-[#2E3856]" x-text="current.quiz.question"></p>
                        <div class="grid gap-2.5 sm:grid-cols-2">
                            <template x-for="(opt, oIdx) in current.quiz.options" :key="oIdx">
                                <button type="button"
                                        class="p-3.5 rounded-xl border text-left text-sm font-semibold transition"
                                        :class="selectedOption === null
                                            ? 'bg-[#F6F7FB] border-[#CFD8F2] hover:border-[#4255FF] text-[#2E3856]'
                                            : (oIdx === current.quiz.correct
                                                ? 'bg-[#ECFDF5] border-[#10B981] text-[#047857]'
                                                : (selectedOption === oIdx
                                                    ? 'bg-[#FEF2F2] border-[#DC2626] text-[#991B1B]'
                                                    : 'bg-[#F6F7FB] border-[#E2E7F0] text-[#7A849E]'))"
                                        @click="pickQuizOption(oIdx)"
                                        x-text="opt"></button>
                            </template>
                        </div>
                        <div x-show="selectedOption !== null" x-cloak class="p-3.5 rounded-xl bg-[#F6F7FB] border border-[#CFD8F2] text-sm text-[#2E3856]">
                            <strong x-text="selectedOption === current.quiz.correct ? 'Correct! ' : 'Not quite. '"></strong>
                            <span x-text="current.quiz.explain"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- END: Interactive "Try Before Signup" Mini AI Sandbox --}}

    {{-- START: Compact 2x2 Notebook Studio Feature Grid (Zero Clipping, Balanced Height) --}}
    <section id="notebook-studio" class="py-12 bg-white">
        <div class="ed-container space-y-6">
            <div class="max-w-2xl">
                <h2 class="ed-display text-2xl sm:text-3xl font-extrabold text-[#2E3856]">Everything inside your personal Notebook Studio</h2>
                <p class="text-sm text-[#586380] mt-1">Built for focused exam prep, university semesters, and technical skill mastery.</p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                {{-- Card 1: Upload PDFs & Handwritten Notes --}}
                <article class="qz-feat-card">
                    <div class="qz-feat-strip">
                        <img src="{{ asset('images/feature-upload-notes.jpg') }}"
                             alt="Handwritten study notes and printed MCQ practice paper on a light desk"
                             loading="lazy"
                             decoding="async"
                             class="qz-feat-strip__img">
                    </div>
                    <div class="p-5 space-y-2">
                        <div class="flex items-center gap-2.5">
                            <span class="w-9 h-9 rounded-xl bg-[#EEF0FF] text-[#4255FF] grid place-items-center shrink-0">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                            </span>
                            <h3 class="text-lg font-bold text-[#2E3856]">Upload What You Have</h3>
                        </div>
                        <p class="text-sm leading-relaxed text-[#586380]">Add PDFs, PYQs, syllabus text, handwritten images, or YouTube links. Toggle any source ON/OFF for cited answers.</p>
                    </div>
                </article>

                {{-- Card 2: Study in Your Language (Fresh UPSC Polity Example) --}}
                <article class="qz-feat-card">
                    <div class="qz-feat-strip qz-feat-strip--ui qz-feat-strip--lang">
                        <div class="qz-feat-strip__ui">
                            <div class="flex flex-wrap gap-2">
                                <span class="qz-mini-pill bg-[#4255FF] text-white border-[#4255FF]">Hinglish</span>
                                <span class="qz-mini-pill">हिन्दी</span>
                                <span class="qz-mini-pill">தமிழ்</span>
                                <span class="qz-mini-pill">English</span>
                            </div>
                            <div class="qz-mini-card">
                                <p class="text-xs font-semibold text-[#2E3856]">"Article 32 ko Ambedkar ji ne Constitution ka Heart &amp; Soul kaha — 5 writs directly SC mein."</p>
                                <p class="text-[11px] font-medium text-[#10B981] mt-1">Technical terms kept in English</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-5 space-y-2">
                        <div class="flex items-center gap-2.5">
                            <span class="w-9 h-9 rounded-xl bg-[#ECFDF5] text-[#10B981] grid place-items-center shrink-0">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
                            </span>
                            <h3 class="text-lg font-bold text-[#2E3856]">Study in Your Language</h3>
                        </div>
                        <p class="text-sm leading-relaxed text-[#586380]">Explanations adapt to Hinglish, Hindi, English, Tamil, and 14+ languages while keeping technical terms in English.</p>
                    </div>
                </article>

                {{-- Card 3: Complete Study Tools --}}
                <article class="qz-feat-card">
                    <div class="qz-feat-strip qz-feat-strip--ui qz-feat-strip--tools">
                        <div class="qz-feat-strip__ui">
                            <div class="grid grid-cols-3 gap-2">
                                <div class="qz-mini-card text-center space-y-1">
                                    <span class="qz-wave justify-center" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span></span>
                                    <p class="text-[11px] font-bold text-[#2E3856]">Audio</p>
                                </div>
                                <div class="qz-mini-card text-center space-y-1">
                                    <span class="inline-flex w-6 h-5 rounded bg-[#EEF0FF] border border-[#C7D2F0] items-center justify-center text-[10px] font-extrabold text-[#4255FF]">Q/A</span>
                                    <p class="text-[11px] font-bold text-[#2E3856]">Flashcards</p>
                                </div>
                                <div class="qz-mini-card text-center space-y-1">
                                    <span class="inline-flex w-6 h-5 rounded bg-[#FFFBEB] border border-[#FDE68A] items-center justify-center text-[10px] font-extrabold text-[#B45309]">4/5</span>
                                    <p class="text-[11px] font-bold text-[#2E3856]">PYQ Quiz</p>
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-1.5">
                                <span class="qz-mini-pill">Concept Maps</span>
                                <span class="qz-mini-pill">Briefing Doc</span>
                                <span class="qz-mini-pill">FAQs</span>
                            </div>
                        </div>
                    </div>
                    <div class="p-5 space-y-2">
                        <div class="flex items-center gap-2.5">
                            <span class="w-9 h-9 rounded-xl bg-[#FFFBEB] text-[#D97706] grid place-items-center shrink-0">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"></path><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path></svg>
                            </span>
                            <h3 class="text-lg font-bold text-[#2E3856]">Complete Study Tools</h3>
                        </div>
                        <p class="text-sm leading-relaxed text-[#586380]">Get Audio Notes, Briefing Docs, FAQs, Timelines, Concept Maps, Flashcards, and Quizzes from your active sources.</p>
                    </div>
                </article>

                {{-- Card 4: Private or Public + Fork (Clean Non-Clipping Rows) --}}
                <article class="qz-feat-card">
                    <div class="qz-feat-strip qz-feat-strip--ui qz-feat-strip--fork">
                        <div class="qz-feat-strip__ui">
                            <div class="qz-mini-card flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-[#2E3856] flex items-center gap-2 truncate">
                                    <span class="w-2 h-2 rounded-full bg-[#7A849E] shrink-0"></span>
                                    GATE CS · OS Notes
                                </span>
                                <span class="px-2 py-0.5 rounded-full bg-[#EDF0F7] text-[#586380] text-[10px] font-bold shrink-0">Private</span>
                            </div>
                            <div class="qz-mini-card flex items-center justify-between gap-2 border-[#4255FF]">
                                <span class="text-xs font-bold text-[#2E3856] flex items-center gap-2 truncate">
                                    <span class="w-2 h-2 rounded-full bg-[#10B981] shrink-0"></span>
                                    RRB JE · Quant Drills
                                </span>
                                <span class="px-2 py-0.5 rounded-full bg-[#ECFDF5] text-[#047857] text-[10px] font-bold shrink-0">Public · Fork →</span>
                            </div>
                        </div>
                    </div>
                    <div class="p-5 space-y-2">
                        <div class="flex items-center gap-2.5">
                            <span class="w-9 h-9 rounded-xl bg-[#EEF0FF] text-[#4255FF] grid place-items-center shrink-0">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="18" r="3"></circle><circle cx="6" cy="6" r="3"></circle><circle cx="18" cy="6" r="3"></circle><path d="M18 9v1a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V9"></path><line x1="12" y1="12" x2="12" y2="15"></line></svg>
                            </span>
                            <h3 class="text-lg font-bold text-[#2E3856]">Private or Public + Fork</h3>
                        </div>
                        <p class="text-sm leading-relaxed text-[#586380]">Keep notebooks private by default, or publish them to <a href="{{ route('courses.explore') }}" class="font-bold text-[#4255FF] hover:underline">Explore</a> so classmates can copy and edit.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>
    {{-- END: Compact 2x2 Notebook Studio Feature Grid --}}

    {{-- START: Contained Rounded Pre-Footer Card with Atmospheric Desk Depth --}}
    <section class="qz-cta-wrap">
        <div class="ed-container">
            <div class="qz-cta-banner">
                <img src="{{ asset('images/prefooter-desk.jpg') }}"
                     alt=""
                     loading="lazy"
                     decoding="async"
                     class="qz-cta-banner__bg"
                     aria-hidden="true">
                <div class="qz-cta-banner__scrim" aria-hidden="true"></div>
                <div class="relative z-10 flex flex-wrap items-center justify-between gap-6">
                    <div class="max-w-xl">
                        <h2 class="ed-display text-2xl sm:text-3xl font-extrabold text-white">Ready to build your first AI Notebook?</h2>
                        <p class="text-sm text-[#DDE3F5] mt-1.5">Upload your syllabus or fork a public notebook from Explore in seconds.</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('courses.explore') }}" class="px-5 py-2.5 rounded-full border border-white/30 bg-white/10 backdrop-blur-sm text-sm font-bold text-white hover:bg-white/20 transition">Explore Notebooks</a>
                        <a href="{{ route('register') }}" class="ed-btn-primary">Create Account →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- END: Contained Rounded Pre-Footer Card --}}

    @include('partials.site-footer')
</div>
@endsection
{{-- END: public/home.blade.php --}}
