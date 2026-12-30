{{-- START: courses/explore.blade.php - 3-Level Clean Courses Catalog (Pillars -> Grouped Program Cards -> Program Subjects) --}}
@extends(auth()->check() ? 'layouts.app-notebook' : 'layouts.public', auth()->check() ? ['switcherCourses' => $userCourses] : [])

@section('title', 'Courses — Mudgal-Study')

@section('content')
@guest
    @include('partials.site-header')
@endguest

@php
    $allRows = $publicCourses->getCollection();

    $countMatches = function (array $keywords) use ($allRows): int {
        return $allRows->filter(function ($c) use ($keywords) {
            foreach ($keywords as $kw) {
                if (stripos($c->title, $kw) !== false || stripos((string) $c->description, $kw) !== false) {
                    return true;
                }
            }
            return false;
        })->count();
    };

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
                    'sub' => 'Pick your undergraduate degree to view semester-wise subjects.',
                    'programs' => [
                        ['sub' => 'btech', 'title' => 'B.Tech', 'desc' => 'Core CS & engineering semester courses with notes & PYQs.', 'count' => $countMatches(['B.Tech', 'B.E.'])],
                        ['sub' => 'bsc', 'title' => 'B.Sc (CS / IT)', 'desc' => 'Programming, DBMS, OS & discrete math semester tracks.', 'count' => $countMatches(['B.Sc'])],
                        ['sub' => 'bca', 'title' => 'BCA', 'desc' => 'C/C++, Java, Web Dev, Data Structures & exam PYQs.', 'count' => $countMatches(['BCA'])],
                    ],
                ],
                [
                    'heading' => 'PG — Postgraduate Programs',
                    'sub' => 'Pick your postgraduate degree to open all subject courses.',
                    'programs' => [
                        ['sub' => 'mtech', 'title' => 'M.Tech / M.E.', 'desc' => 'First Semester subjects: CSME 101A, 102A, 103A & 104A.', 'count' => $countMatches(['CSME', 'M.Tech', 'M.E.'])],
                        ['sub' => 'mca', 'title' => 'MCA', 'desc' => 'Algorithms, CN, OS, ML & software engineering modules.', 'count' => $countMatches(['MCA'])],
                        ['sub' => 'msc', 'title' => 'M.Sc (CS / IT)', 'desc' => 'Theory of computation, AI, databases & semester PYQs.', 'count' => $countMatches(['M.Sc'])],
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
                    'programs' => [
                        ['sub' => 'gate', 'title' => 'GATE CS & IT', 'desc' => 'Complete subject-wise prep with visual maps & PYQs.', 'count' => $countMatches(['GATE', 'ESE'])],
                        ['sub' => 'upsc', 'title' => 'CUET PG (CS)', 'desc' => 'High-yield syllabus notes, topic tests & mock series.', 'count' => $countMatches(['CUET'])],
                        ['sub' => 'nimcet', 'title' => 'NIMCET (MCA)', 'desc' => 'Math, Reasoning, Computer Awareness & PYQs.', 'count' => $countMatches(['NIMCET'])],
                        ['sub' => 'net', 'title' => 'UGC NET / JRF (CS)', 'desc' => 'Unit-wise CS Paper II notes & previous year papers.', 'count' => $countMatches(['NET'])],
                    ],
                ],
                [
                    'heading' => 'Central Government Exams (CS / IT)',
                    'sub' => 'Scientist, Engineer & IT Officer recruitment across India.',
                    'programs' => [
                        ['sub' => 'isro', 'title' => 'ISRO Scientist (CS)', 'desc' => 'Core CS subjects + previous ISRO technical papers.', 'count' => $countMatches(['ISRO'])],
                        ['sub' => 'nic', 'title' => 'NIC Scientist-B', 'desc' => 'Technical CS, CN, DBMS, OS & software engineering.', 'count' => $countMatches(['NIC'])],
                        ['sub' => 'drdo', 'title' => 'DRDO & BARC (CS)', 'desc' => 'Concept drills & numerical practice for PSU exams.', 'count' => $countMatches(['DRDO', 'BARC'])],
                        ['sub' => 'banking', 'title' => 'IBPS SO & RRB JE (IT)', 'desc' => 'DBMS, Networking, Security & rapid revision notes.', 'count' => $countMatches(['IBPS', 'RRB'])],
                    ],
                ],
                [
                    'heading' => 'State Government Exams (CS / IT)',
                    'sub' => 'State PSC, Programmer, Lecturer & Computer Instructor exams.',
                    'programs' => [
                        ['sub' => 'rpsc', 'title' => 'RPSC Programmer', 'desc' => 'SAD, DBMS, Networking, Java & Rajasthan GK prep.', 'count' => $countMatches(['RPSC'])],
                        ['sub' => 'rsmssb', 'title' => 'RSMSSB IA / Instructor', 'desc' => 'Complete IT fundamentals, pedagogy & mock tests.', 'count' => $countMatches(['RSMSSB'])],
                        ['sub' => 'uppsc', 'title' => 'UPPSC / BPSC (CS)', 'desc' => 'State-level computer science lecturer exam tracks.', 'count' => $countMatches(['UPPSC', 'BPSC'])],
                        ['sub' => 'stateit', 'title' => 'State PSC IT Officer', 'desc' => 'Core CS syllabus + state-specific previous papers.', 'count' => $countMatches(['State PSC'])],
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
                    'programs' => [
                        ['sub' => 'web', 'title' => 'Full-Stack Web Dev', 'desc' => 'Laravel, React, REST APIs, auth & cloud deployment.', 'count' => $countMatches(['Web', 'Laravel', 'React'])],
                        ['sub' => 'dsa', 'title' => 'DSA & Interviews', 'desc' => 'Arrays, trees, graphs, DP & timed coding drills.', 'count' => $countMatches(['DSA'])],
                        ['sub' => 'sysdesign', 'title' => 'System Design', 'desc' => 'Caching, queues, load balancers & scalable architecture.', 'count' => $countMatches(['System Design'])],
                    ],
                ],
                [
                    'heading' => 'AI, Data & Cloud',
                    'sub' => 'Modern AI engineering, analytics & deployment skills.',
                    'programs' => [
                        ['sub' => 'ml', 'title' => 'AI & Machine Learning', 'desc' => 'Python, ML models, LLMs, RAG & Gemini API projects.', 'count' => $countMatches(['AI', 'Machine Learning'])],
                        ['sub' => 'data', 'title' => 'Data Science & SQL', 'desc' => 'Statistics, Pandas, SQL optimization & visualization.', 'count' => $countMatches(['Data Science', 'SQL'])],
                        ['sub' => 'cloud', 'title' => 'Cloud & DevOps', 'desc' => 'Docker, CI/CD pipelines & cloud deployments.', 'count' => $countMatches(['Cloud', 'DevOps'])],
                    ],
                ],
                [
                    'heading' => 'Security & Core Engineering',
                    'sub' => 'Foundational systems, Linux & cybersecurity skills.',
                    'programs' => [
                        ['sub' => 'security', 'title' => 'Cybersecurity & Networks', 'desc' => 'Ethical hacking basics, OWASP, firewalls & TLS.', 'count' => $countMatches(['Cyber', 'Security'])],
                        ['sub' => 'linux', 'title' => 'Linux, Git & Shell', 'desc' => 'Production servers, SSH, cron & version control.', 'count' => $countMatches(['Linux', 'Git'])],
                    ],
                ],
            ],
        ],
    ];

    $activePillar = $goalFilter !== '' ? ($pillars[$goalFilter] ?? null) : null;
    $activeProgram = null;
    if ($activePillar && $sub !== '') {
        foreach ($activePillar['rows'] as $row) {
            foreach ($row['programs'] as $prog) {
                if ($prog['sub'] === $sub) {
                    $activeProgram = $prog;
                    break 2;
                }
            }
        }
    }
    $showSubjectListing = $search !== '' || $sub !== '';
@endphp

<main class="nb-dash min-h-[calc(100vh-96px)] flex flex-col justify-start py-8 sm:py-10 space-y-8">
    @if (session('status'))
        <div class="nb-alert nb-alert--success">{{ session('status') }}</div>
    @endif

    {{-- CENTERED PAGE HEADING --}}
    <div class="text-center max-w-2xl mx-auto space-y-2">
        @if ($activeProgram && $activePillar)
            <a href="{{ route('courses.explore', ['goal_type' => $goalFilter]) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#4255FF] hover:underline mb-1">
                ← Back to {{ $activePillar['title'] }}
            </a>
            <h1 class="nb-dash__title text-center">{{ $activeProgram['title'] }}</h1>
            <p class="nb-dash__sub text-center">{{ $activeProgram['desc'] }}</p>
        @elseif ($activePillar)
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

    {{-- LEVEL 1: 3 CLEAN TALL CATEGORY CARDS --}}
    @if (! $activePillar && ! $showSubjectListing)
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
                   placeholder="Or search any subject directly (e.g., CSME 101A, Machine Learning, DBMS, GATE)…"
                   class="nb-input flex-1 min-w-[200px]">
            <button type="submit" class="nb-btn nb-btn--primary rounded-full px-5">Search</button>
        </form>

        <section class="grid gap-5 md:grid-cols-3 pt-2">
            <div class="nb-overview-card p-6 space-y-1.5">
                <p class="text-xs font-extrabold uppercase tracking-wide text-[#4255FF]">01 · Structured Modules</p>
                <h3 class="text-base font-extrabold">Syllabus &amp; PYQ Aligned</h3>
                <p class="text-sm opacity-75 leading-relaxed">Every subject breaks down into modules, high-priority topics, and unit weightage matching real university &amp; exam papers.</p>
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

    {{-- LEVEL 3: SUBJECTS INSIDE A CHOSEN PROGRAM (or Search Results) --}}
    @elseif ($showSubjectListing)
        <form method="GET" action="{{ route('courses.explore') }}" class="nb-filter-bar">
            @if ($goalFilter !== '')
                <input type="hidden" name="goal_type" value="{{ $goalFilter }}">
            @endif
            @if ($sub !== '')
                <input type="hidden" name="sub" value="{{ $sub }}">
            @endif
            <input type="text" name="q" value="{{ $search }}" placeholder="Search subjects…" class="nb-input flex-1 min-w-[200px]">
            @if ($search !== '')
                <a href="{{ route('courses.explore', array_filter(['goal_type' => $goalFilter, 'sub' => $sub])) }}" class="nb-btn rounded-full">Clear</a>
            @endif
            <button type="submit" class="nb-btn nb-btn--primary rounded-full px-5">Search</button>
        </form>

        @if ($publicCourses->isEmpty())
            <div class="nb-overview-card text-center py-12 space-y-3">
                <p class="text-base font-extrabold">Subjects for this program are coming soon</p>
                <p class="text-sm opacity-75 max-w-md mx-auto">Upload your syllabus PDF inside your private AI Notebook to generate a complete custom study plan right now.</p>
                <div class="flex flex-wrap justify-center gap-2 pt-1">
                    <a href="{{ route('courses.explore', $goalFilter !== '' ? ['goal_type' => $goalFilter] : []) }}" class="nb-btn nb-btn--sm rounded-full px-4">← Back</a>
                    @auth
                        <a href="{{ route('dashboard', ['create' => 1]) }}" class="nb-btn nb-btn--primary nb-btn--sm rounded-full px-4">Create Private Notebook →</a>
                    @else
                        <a href="{{ route('register') }}" class="nb-btn nb-btn--primary nb-btn--sm rounded-full px-4">Start Free →</a>
                    @endauth
                </div>
            </div>
        @else
            <section class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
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
                            <a href="{{ route('courses.show', $pub) }}" class="nb-btn nb-btn--sm rounded-full flex-1 justify-center">View Syllabus →</a>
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
            </section>
        @endif

    {{-- LEVEL 2: CLEAN GROUPED PROGRAM ROWS (NO INDIVIDUAL SUBJECT CLUTTER!) --}}
    @else
        <div class="space-y-9">
            @foreach ($activePillar['rows'] as $row)
                @php $rowLiveCount = collect($row['programs'])->sum('count'); @endphp
                <section class="space-y-5">
                    <div class="rounded-2xl border px-5 py-4 text-center space-y-1.5"
                         style="background-color: var(--nb-brand-soft, #EEF0FF); border-color: var(--nb-border-strong, #CFD8F2);">
                        <h2 class="text-lg sm:text-xl font-extrabold">{{ $row['heading'] }}</h2>
                        <p class="text-xs sm:text-sm opacity-75">{{ $row['sub'] }}</p>
                        <div class="pt-0.5 flex justify-center">
                            <span class="nb-badge">{{ $rowLiveCount }} live</span>
                        </div>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($row['programs'] as $prog)
                            @if ($prog['count'] > 0)
                                <a href="{{ route('courses.explore', ['goal_type' => $goalFilter, 'sub' => $prog['sub']]) }}"
                                   class="nb-overview-card flex flex-col justify-between gap-6 p-6 no-underline transition hover:border-[#4255FF] hover:shadow-md">
                                    <div class="space-y-2.5">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="nb-badge">{{ $prog['count'] }} {{ $prog['count'] === 1 ? 'subject live' : 'subjects live' }}</span>
                                            <span class="nb-vis-pill nb-vis-pill--public">Free</span>
                                        </div>
                                        <h3 class="text-xl font-extrabold leading-snug">{{ $prog['title'] }}</h3>
                                        <p class="text-sm opacity-75 leading-relaxed">{{ $prog['desc'] }}</p>
                                    </div>
                                    <div class="pt-3 border-t border-[#EDF0F7] text-xs font-bold text-[#4255FF]">
                                        Open subjects →
                                    </div>
                                </a>
                            @else
                                <article class="nb-overview-card flex flex-col justify-between gap-6 p-6 border-dashed">
                                    <div class="space-y-2.5">
                                        <span class="nb-badge nb-badge--muted">Coming Soon</span>
                                        <h3 class="text-lg font-extrabold leading-snug">{{ $prog['title'] }}</h3>
                                        <p class="text-sm opacity-70 leading-relaxed">{{ $prog['desc'] }}</p>
                                    </div>
                                    <div class="pt-3 border-t border-[#EDF0F7]">
                                        @auth
                                            <a href="{{ route('dashboard', ['create' => 1]) }}" class="text-xs font-bold text-[#4255FF] hover:underline">Build Private Notebook →</a>
                                        @else
                                            <a href="{{ route('register') }}" class="text-xs font-bold text-[#4255FF] hover:underline">Start with AI Notebook →</a>
                                        @endauth
                                    </div>
                                </article>
                            @endif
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
