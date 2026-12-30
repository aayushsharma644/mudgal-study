{{-- START: courses/explore.blade.php - 3-Pillar Courses Catalog with Grouped Rows (UG/PG, PG Entrance/Central/State CS Exams, Professional Tracks) --}}
@extends(auth()->check() ? 'layouts.app-notebook' : 'layouts.public', auth()->check() ? ['switcherCourses' => $userCourses] : [])

@section('title', 'Courses — Mudgal-Study')

@section('content')
@guest
    @include('partials.site-header')
@endguest

@php
    $allRows = $publicCourses->getCollection();

    $pillars = [
        'university_exam' => [
            'title' => 'University Exams',
            'subtitle' => 'UG (B.Tech · B.Sc · BCA) & PG (M.Tech / M.E. · MCA · M.Sc)',
            'count' => (int) ($pillarCounts['university_exam'] ?? 0),
            'tags' => ['B.Tech', 'B.Sc / BCA', 'M.Tech / M.E.', 'MCA / M.Sc'],
            'icon' => '<path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path>',
            'rows' => [
                [
                    'heading' => 'UG — Undergraduate Programs',
                    'sub' => 'Semester-wise courses for B.Tech, B.Sc (CS / IT), and BCA students.',
                    'courses' => $allRows->filter(fn ($c) => str_contains($c->title, 'B.Tech') || str_contains($c->title, 'B.Sc') || str_contains($c->title, 'BCA'))->values(),
                    'upcoming' => [
                        ['title' => 'B.Sc (Computer Science / IT)', 'desc' => 'Core programming, DBMS, OS & discrete math semester tracks.'],
                        ['title' => 'BCA (All Semesters)', 'desc' => 'C/C++, Java, Web Dev, Data Structures & exam PYQs.'],
                    ],
                ],
                [
                    'heading' => 'PG — Postgraduate Programs',
                    'sub' => 'Advanced courses for M.Tech / M.E., MCA, and M.Sc (CS / IT) students.',
                    'courses' => $allRows->filter(fn ($c) => str_contains($c->title, 'CSME') || str_contains($c->title, 'M.Tech') || str_contains($c->title, 'M.E.') || str_contains($c->title, 'MCA') || str_contains($c->title, 'M.Sc'))->values(),
                    'upcoming' => [
                        ['title' => 'MCA (Computer Applications)', 'desc' => 'Algorithms, CN, OS, ML & software engineering modules.'],
                        ['title' => 'M.Sc (Computer Science / IT)', 'desc' => 'Theory of computation, AI, databases & semester PYQs.'],
                    ],
                ],
            ],
        ],
        'competitive_exam' => [
            'title' => 'Government & Competitive Exams',
            'subtitle' => 'PG Entrance · Central Govt (CS/IT) · State Govt (CS/IT)',
            'count' => (int) ($pillarCounts['competitive_exam'] ?? 0),
            'tags' => ['GATE CS', 'ISRO / NIC', 'RPSC / IA', 'CUET PG'],
            'icon' => '<path d="M3 21h18"></path><path d="M5 21V7l7-4 7 4v14"></path><path d="M9 21v-6h6v6"></path>',
            'rows' => [
                [
                    'heading' => 'PG Entrance Exams (Computer Science)',
                    'sub' => 'National entrance exams for M.Tech, MCA & PhD admissions.',
                    'courses' => $allRows->filter(fn ($c) => str_contains($c->title, 'GATE') || str_contains($c->title, 'CUET') || str_contains($c->title, 'NIMCET') || str_contains($c->title, 'NET'))->values(),
                    'upcoming' => [
                        ['title' => 'CUET PG (Computer Science)', 'desc' => 'High-yield syllabus notes, topic tests & mock series.'],
                        ['title' => 'NIMCET (MCA Entrance)', 'desc' => 'Math, Reasoning, Computer Awareness & PYQs.'],
                        ['title' => 'UGC NET / JRF (CS)', 'desc' => 'Unit-wise CS Paper II notes & previous year papers.'],
                    ],
                ],
                [
                    'heading' => 'Central Government Exams (CS / IT)',
                    'sub' => 'Scientist, Engineer & IT Officer recruitment across India.',
                    'courses' => $allRows->filter(fn ($c) => str_contains($c->title, 'ISRO') || str_contains($c->title, 'NIC') || str_contains($c->title, 'DRDO') || str_contains($c->title, 'RRB') || str_contains($c->title, 'IBPS'))->values(),
                    'upcoming' => [
                        ['title' => 'ISRO Scientist / Engineer (CS)', 'desc' => 'Core CS subjects + previous ISRO technical papers.'],
                        ['title' => 'NIC Scientist-B / Scientific Officer', 'desc' => 'Technical CS, CN, DBMS, OS & software engineering.'],
                        ['title' => 'DRDO CEPTAM & BARC OCES (CS)', 'desc' => 'Concept drills & numerical practice for PSU exams.'],
                        ['title' => 'IBPS SO (IT Officer) & RRB JE (IT)', 'desc' => 'DBMS, Networking, Security & rapid revision notes.'],
                    ],
                ],
                [
                    'heading' => 'State Government Exams (CS / IT)',
                    'sub' => 'State PSC, Programmer, Lecturer & Computer Instructor exams.',
                    'courses' => $allRows->filter(fn ($c) => str_contains($c->title, 'RPSC') || str_contains($c->title, 'RSMSSB') || str_contains($c->title, 'UPPSC') || str_contains($c->title, 'BPSC'))->values(),
                    'upcoming' => [
                        ['title' => 'RPSC Programmer & System Analyst', 'desc' => 'SAD, DBMS, Networking, Java & Rajasthan GK prep.'],
                        ['title' => 'RSMSSB IA / Computer Instructor', 'desc' => 'Complete IT fundamentals, pedagogy & mock tests.'],
                        ['title' => 'UPPSC Lecturer / BPSC TRE (CS)', 'desc' => 'State-level computer science teacher exam tracks.'],
                        ['title' => 'State PSC IT Officer', 'desc' => 'Core CS syllabus + state-specific previous papers.'],
                    ],
                ],
            ],
        ],
        'skill_mastery' => [
            'title' => 'Professional Courses',
            'subtitle' => 'Software Dev · AI, Data & Cloud · Security & Core Engineering',
            'count' => (int) ($pillarCounts['skill_mastery'] ?? 0),
            'tags' => ['Full-Stack', 'AI & ML', 'DSA', 'Cloud & DevOps'],
            'icon' => '<polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline>',
            'rows' => [
                [
                    'heading' => 'Software Development',
                    'sub' => 'Job-ready engineering tracks for internships & product roles.',
                    'courses' => $allRows->filter(fn ($c) => str_contains($c->title, 'Web') || str_contains($c->title, 'Laravel') || str_contains($c->title, 'DSA') || str_contains($c->title, 'System Design'))->values(),
                    'upcoming' => [
                        ['title' => 'Full-Stack Web Dev (Laravel + React)', 'desc' => 'REST APIs, auth, databases, deployment & live projects.'],
                        ['title' => 'DSA & Coding Interviews', 'desc' => 'Arrays, trees, graphs, DP & timed interview drills.'],
                        ['title' => 'System Design Fundamentals', 'desc' => 'Caching, queues, load balancers & scalable architectures.'],
                    ],
                ],
                [
                    'heading' => 'AI, Data & Cloud',
                    'sub' => 'Modern AI engineering, analytics & deployment skills.',
                    'courses' => $allRows->filter(fn ($c) => str_contains($c->title, 'AI') || str_contains($c->title, 'Data') || str_contains($c->title, 'Cloud') || str_contains($c->title, 'DevOps'))->values(),
                    'upcoming' => [
                        ['title' => 'AI & Machine Learning Engineering', 'desc' => 'Python, ML models, LLMs, RAG & Gemini API projects.'],
                        ['title' => 'Data Science & SQL Analytics', 'desc' => 'Statistics, Pandas, SQL optimization & visualization.'],
                        ['title' => 'Cloud & DevOps (Docker / AWS)', 'desc' => 'Containers, CI/CD pipelines & cloud deployment.'],
                    ],
                ],
                [
                    'heading' => 'Security & Core Engineering',
                    'sub' => 'Foundational systems, Linux & cybersecurity skills.',
                    'courses' => $allRows->filter(fn ($c) => str_contains($c->title, 'Security') || str_contains($c->title, 'Linux') || str_contains($c->title, 'Cyber'))->values(),
                    'upcoming' => [
                        ['title' => 'Cybersecurity & Networking', 'desc' => 'Ethical hacking basics, OWASP, firewalls & TLS.'],
                        ['title' => 'Linux, Git & Shell Mastery', 'desc' => 'Production servers, SSH, cron & version control.'],
                    ],
                ],
            ],
        ],
    ];

    $activePillar = $goalFilter !== '' ? ($pillars[$goalFilter] ?? null) : null;
    $showSearchResults = $search !== '';
@endphp

<main class="nb-dash min-h-[calc(100vh-96px)] flex flex-col justify-start py-8 sm:py-10 space-y-8">
    @if (session('status'))
        <div class="nb-alert nb-alert--success">{{ session('status') }}</div>
    @endif

    <div class="text-center max-w-2xl mx-auto space-y-2">
        @if ($activePillar)
            <a href="{{ route('courses.explore') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#4255FF] hover:underline mb-1">
                ← All 3 Categories
            </a>
            <h1 class="nb-dash__title text-center">{{ $activePillar['title'] }}</h1>
            <p class="nb-dash__sub text-center">{{ $activePillar['subtitle'] }}</p>
        @else
            <h1 class="nb-dash__title text-center">Courses</h1>
            <p class="nb-dash__sub text-center">Choose a category to explore structured courses with lectures, notes, PYQs, and certificates.</p>
        @endif

        <div class="pt-2 flex justify-center">
            @auth
                <a href="{{ route('my-courses.index') }}" class="nb-btn rounded-full px-5">My Courses →</a>
            @else
                <a href="{{ route('register') }}" class="ed-btn-primary">Create Free Account →</a>
            @endauth
        </div>
    </div>

    {{-- LEVEL 1: Strictly 3 Clean Tall Category Cards --}}
    @if (! $activePillar && ! $showSearchResults)
        <section class="grid gap-6 md:grid-cols-3">
            @foreach ($pillars as $key => $pillar)
                <a href="{{ route('courses.explore', ['goal_type' => $key]) }}"
                   class="nb-overview-card flex flex-col justify-between gap-8 p-7 sm:p-8 min-h-[270px] no-underline transition hover:border-[#4255FF] hover:shadow-md">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-3">
                            <span class="nb-icon-badge w-12 h-12 rounded-2xl">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $pillar['icon'] !!}</svg>
                            </span>
                            <span class="nb-badge {{ $pillar['count'] > 0 ? '' : 'nb-badge--muted' }}">
                                {{ $pillar['count'] > 0 ? $pillar['count'] . ' ' . ($pillar['count'] === 1 ? 'course' : 'courses') : 'Coming Soon' }}
                            </span>
                        </div>
                        <div class="space-y-2">
                            <h2 class="text-xl font-extrabold leading-snug">{{ $pillar['title'] }}</h2>
                            <p class="text-sm opacity-75 leading-relaxed">{{ $pillar['subtitle'] }}</p>
                        </div>
                    </div>

                    <div class="space-y-3 pt-4 border-t border-[#EDF0F7]">
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($pillar['tags'] as $tag)
                                <span class="nb-badge nb-badge--muted">{{ $tag }}</span>
                            @endforeach
                        </div>
                        <p class="text-xs font-bold text-[#4255FF]">Browse category →</p>
                    </div>
                </a>
            @endforeach
        </section>

        <form method="GET" action="{{ route('courses.explore') }}" class="nb-filter-bar">
            <input type="text"
                   name="q"
                   value="{{ $search }}"
                   placeholder="Or search any course directly (e.g., CSME 101A, Machine Learning, DBMS, GATE)…"
                   class="nb-input flex-1 min-w-[200px]">
            <button type="submit" class="nb-btn nb-btn--primary rounded-full px-5">Search</button>
        </form>

        <section class="grid gap-5 md:grid-cols-3 pt-2">
            <div class="nb-overview-card p-6 space-y-1.5">
                <p class="text-xs font-extrabold uppercase tracking-wide text-[#4255FF]">01 · Structured Modules</p>
                <h3 class="text-base font-extrabold">Syllabus &amp; PYQ Aligned</h3>
                <p class="text-sm opacity-75 leading-relaxed">Every course breaks down into modules, high-priority topics, and unit weightage matching real university &amp; exam papers.</p>
            </div>
            <div class="nb-overview-card p-6 space-y-1.5">
                <p class="text-xs font-extrabold uppercase tracking-wide text-[#4255FF]">02 · Classroom Player</p>
                <h3 class="text-base font-extrabold">Video + Notes + Diagrams</h3>
                <p class="text-sm opacity-75 leading-relaxed">Watch curated 16:9 lectures alongside Hinglish/English revision notes, visual concept maps, and solved numericals.</p>
            </div>
            <div class="nb-overview-card p-6 space-y-1.5">
                <p class="text-xs font-extrabold uppercase tracking-wide text-[#4255FF]">03 · Private AI Companion</p>
                <h3 class="text-base font-extrabold">Instant Doubt Solving</h3>
                <p class="text-sm opacity-75 leading-relaxed">Ask questions anytime, generate flashcards &amp; quizzes, and keep your own personal notebooks 100% private.</p>
            </div>
        </section>

    {{-- SEARCH RESULTS VIEW --}}
    @elseif ($showSearchResults)
        <form method="GET" action="{{ route('courses.explore') }}" class="nb-filter-bar">
            @if ($goalFilter !== '')
                <input type="hidden" name="goal_type" value="{{ $goalFilter }}">
            @endif
            <input type="text" name="q" value="{{ $search }}" placeholder="Search courses…" class="nb-input flex-1 min-w-[200px]">
            <a href="{{ route('courses.explore', $goalFilter !== '' ? ['goal_type' => $goalFilter] : []) }}" class="nb-btn rounded-full">Clear</a>
            <button type="submit" class="nb-btn nb-btn--primary rounded-full px-5">Search</button>
        </form>

        @if ($publicCourses->isEmpty())
            <div class="nb-overview-card text-center py-12 space-y-2">
                <p class="text-base font-extrabold">No courses found for "{{ $search }}"</p>
                <p class="text-sm opacity-75">Try another keyword or browse our 3 main categories.</p>
            </div>
        @else
            <section class="nb-notebook-grid">
                @foreach ($publicCourses as $pub)
                    <article class="nb-card">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="nb-badge">{{ str_contains($pub->title, 'CSME') ? 'M.Tech / M.E. Sem 1' : $pub->goal_type_label }}</span>
                                <span class="nb-vis-pill nb-vis-pill--public">{{ $pub->price_inr > 0 ? '₹' . number_format($pub->price_inr) : 'Free' }}</span>
                            </div>
                            <div>
                                <h2 class="text-base font-extrabold leading-snug">{{ $pub->title }}</h2>
                                @if ($pub->description)
                                    <p class="text-xs opacity-75 mt-1 line-clamp-2">{{ $pub->description }}</p>
                                @endif
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="nb-badge nb-badge--muted">{{ (int) $pub->topics_count }} lessons</span>
                                <span class="nb-badge nb-badge--muted">{{ $pub->level ?? 'Beginner' }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 pt-3 border-t border-[#EDF0F7]">
                            <a href="{{ route('courses.show', $pub) }}" class="nb-btn nb-btn--sm rounded-full flex-1 justify-center">View Course →</a>
                            @auth
                                <form method="POST" action="{{ route('courses.enroll', $pub) }}" class="flex-1">
                                    @csrf
                                    <button type="submit" class="nb-btn nb-btn--primary nb-btn--sm rounded-full w-full">Enroll Free →</button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="nb-btn nb-btn--primary nb-btn--sm rounded-full flex-1 justify-center">Enroll Free →</a>
                            @endauth
                        </div>
                    </article>
                @endforeach
            </section>
        @endif

    {{-- LEVEL 2: Clean Grouped Horizontal Rows (UG/PG, PG Entrance/Central/State, Pro Tracks) --}}
    @else
        <form method="GET" action="{{ route('courses.explore') }}" class="nb-filter-bar">
            <input type="hidden" name="goal_type" value="{{ $goalFilter }}">
            <input type="text"
                   name="q"
                   value="{{ $search }}"
                   placeholder="Search inside {{ $activePillar['title'] }}…"
                   class="nb-input flex-1 min-w-[200px]">
            <button type="submit" class="nb-btn nb-btn--primary rounded-full px-5">Search</button>
        </form>

        <div class="space-y-9">
            @foreach ($activePillar['rows'] as $row)
                <section class="space-y-4">
                    <div class="rounded-2xl bg-[#EEF0FF] border border-[#CFD8F2] px-5 py-4 text-center space-y-1.5" style="background-color: var(--nb-brand-soft, #EEF0FF); border-color: var(--nb-border-strong, #CFD8F2);">
                        <h2 class="text-lg sm:text-xl font-extrabold">{{ $row['heading'] }}</h2>
                        <p class="text-xs sm:text-sm opacity-75">{{ $row['sub'] }}</p>
                        <div class="pt-0.5 flex justify-center">
                            <span class="nb-badge">
                                {{ $row['courses']->count() }} live
                            </span>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                        {{-- Live Published Official Courses in This Row --}}
                        @foreach ($row['courses'] as $pub)
                            <article class="nb-card">
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="nb-badge">{{ str_contains($pub->title, 'CSME') ? 'M.Tech / M.E. Sem 1' : 'Live Course' }}</span>
                                        <span class="nb-vis-pill nb-vis-pill--public">{{ $pub->price_inr > 0 ? '₹' . number_format($pub->price_inr) : 'Free' }}</span>
                                    </div>
                                    <div>
                                        <h3 class="text-base font-extrabold leading-snug">{{ $pub->title }}</h3>
                                        @if ($pub->description)
                                            <p class="text-xs opacity-75 mt-1 line-clamp-2">{{ $pub->description }}</p>
                                        @endif
                                    </div>
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="nb-badge nb-badge--muted">{{ (int) $pub->topics_count }} lessons</span>
                                        <span class="nb-badge nb-badge--muted">{{ $pub->level ?? 'Beginner' }}</span>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 pt-3 border-t border-[#EDF0F7]">
                                    <a href="{{ route('courses.show', $pub) }}" class="nb-btn nb-btn--sm rounded-full flex-1 justify-center">View Course →</a>
                                    @auth
                                        <form method="POST" action="{{ route('courses.enroll', $pub) }}" class="flex-1">
                                            @csrf
                                            <button type="submit" class="nb-btn nb-btn--primary nb-btn--sm rounded-full w-full">Enroll Free</button>
                                        </form>
                                    @else
                                        <a href="{{ route('login') }}" class="nb-btn nb-btn--primary nb-btn--sm rounded-full flex-1 justify-center">Enroll Free</a>
                                    @endauth
                                </div>
                            </article>
                        @endforeach

                        {{-- Upcoming Structured Programs in This Row --}}
                        @foreach ($row['upcoming'] as $up)
                            <article class="nb-overview-card flex flex-col justify-between gap-4 p-5 border-dashed">
                                <div class="space-y-2">
                                    <span class="nb-badge nb-badge--muted">Coming Soon</span>
                                    <h3 class="text-sm font-extrabold leading-snug">{{ $up['title'] }}</h3>
                                    <p class="text-xs opacity-70 leading-relaxed">{{ $up['desc'] }}</p>
                                </div>
                                <div class="pt-2 border-t border-[#EDF0F7]">
                                    @auth
                                        <a href="{{ route('dashboard', ['create' => 1]) }}" class="text-xs font-bold text-[#4255FF] hover:underline">Build Private Notebook →</a>
                                    @else
                                        <a href="{{ route('register') }}" class="text-xs font-bold text-[#4255FF] hover:underline">Start with AI Notebook →</a>
                                    @endauth
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    @endif
</main>

@guest
    @include('partials.site-footer')
@endguest
@endsection
{{-- END: courses/explore.blade.php --}}
