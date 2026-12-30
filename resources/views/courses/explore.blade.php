{{-- START: courses/explore.blade.php - 3-Level Official Courses Catalog (Pillars → Clean Degree/Exam Program Rows → Subject List) --}}
@extends(auth()->check() ? 'layouts.app-notebook' : 'layouts.public', auth()->check() ? ['switcherCourses' => $userCourses] : [])

@section('title', 'Courses — Mudgal-Study')

@section('content')
@guest
    @include('partials.site-header')
@endguest

@php
    $allCourses = $publicCourses->getCollection();

    $countMatching = fn (array $terms) => $allCourses->filter(function ($c) use ($terms) {
        foreach ($terms as $t) {
            if (str_contains($c->title, $t)) {
                return true;
            }
        }
        return false;
    })->count();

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
                    'sub' => 'Select your degree to view semester-wise courses & PYQs.',
                    'programs' => [
                        ['sub' => 'btech', 'title' => 'B.Tech', 'desc' => 'Engineering semesters: DBMS, OS, CN, Algorithms & core CS subjects.', 'count' => $countMatching(['B.Tech'])],
                        ['sub' => 'bsc', 'title' => 'B.Sc (Computer Science / IT)', 'desc' => 'Core programming, DBMS, operating systems & discrete math tracks.', 'count' => $countMatching(['B.Sc'])],
                        ['sub' => 'bca', 'title' => 'BCA (Computer Applications)', 'desc' => 'C/C++, Java, Web Dev, Data Structures & semester exam PYQs.', 'count' => $countMatching(['BCA'])],
                    ],
                ],
                [
                    'heading' => 'PG — Postgraduate Programs',
                    'sub' => 'Select your postgraduate program to open all subjects inside.',
                    'programs' => [
                        ['sub' => 'mtech', 'title' => 'M.Tech / M.E.', 'desc' => 'First Semester CSME 101A–104A: AOS, Algorithms, ACN & Machine Learning.', 'count' => $countMatching(['CSME', 'M.Tech', 'M.E.'])],
                        ['sub' => 'mca', 'title' => 'MCA (Computer Applications)', 'desc' => 'Algorithms, CN, OS, ML & software engineering modules.', 'count' => $countMatching(['MCA'])],
                        ['sub' => 'msc', 'title' => 'M.Sc (Computer Science / IT)', 'desc' => 'Theory of computation, AI, databases & semester PYQs.', 'count' => $countMatching(['M.Sc'])],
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
                        ['sub' => 'gate', 'title' => 'GATE CS & IT', 'desc' => 'Core CS subjects, solved numericals, weightage & PYQ drills.', 'count' => $countMatching(['GATE'])],
                        ['sub' => 'upsc', 'title' => 'CUET PG (Computer Science)', 'desc' => 'High-yield syllabus notes, topic tests & mock series.', 'count' => $countMatching(['CUET'])],
                        ['sub' => 'ssc', 'title' => 'NIMCET & UGC NET (CS)', 'desc' => 'MCA entrance & Paper II CS notes with previous year papers.', 'count' => $countMatching(['NIMCET', 'NET'])],
                    ],
                ],
                [
                    'heading' => 'Central Government Exams (CS / IT)',
                    'sub' => 'Scientist, Engineer & IT Officer recruitment across India.',
                    'programs' => [
                        ['sub' => 'gate', 'title' => 'ISRO Scientist / Engineer (CS)', 'desc' => 'Core CS subjects + previous ISRO technical papers.', 'count' => $countMatching(['ISRO'])],
                        ['sub' => 'gate', 'title' => 'NIC Scientist-B & DRDO (CS)', 'desc' => 'Technical CS, CN, DBMS, OS & software engineering.', 'count' => $countMatching(['NIC', 'DRDO'])],
                        ['sub' => 'banking', 'title' => 'IBPS SO (IT) & RRB JE (IT)', 'desc' => 'DBMS, Networking, Security & rapid revision notes.', 'count' => $countMatching(['IBPS', 'RRB'])],
                    ],
                ],
                [
                    'heading' => 'State Government Exams (CS / IT)',
                    'sub' => 'State PSC, Programmer, Lecturer & Computer Instructor exams.',
                    'programs' => [
                        ['sub' => 'upsc', 'title' => 'RPSC Programmer & Analyst', 'desc' => 'SAD, DBMS, Networking, Java & state GK prep.', 'count' => $countMatching(['RPSC'])],
                        ['sub' => 'upsc', 'title' => 'RSMSSB IA / Computer Instructor', 'desc' => 'Complete IT fundamentals, pedagogy & mock tests.', 'count' => $countMatching(['RSMSSB'])],
                        ['sub' => 'upsc', 'title' => 'UPPSC Lecturer / BPSC TRE (CS)', 'desc' => 'State-level computer science teacher exam tracks.', 'count' => $countMatching(['UPPSC', 'BPSC'])],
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
                        ['sub' => 'web', 'title' => 'Full-Stack Web Dev', 'desc' => 'Laravel, React, REST APIs, databases & live deployment.', 'count' => $countMatching(['Web', 'Laravel'])],
                        ['sub' => 'dsa', 'title' => 'DSA & Coding Interviews', 'desc' => 'Arrays, trees, graphs, DP & timed interview drills.', 'count' => $countMatching(['DSA'])],
                        ['sub' => 'web', 'title' => 'System Design Fundamentals', 'desc' => 'Caching, queues, load balancers & scalable architectures.', 'count' => $countMatching(['System Design'])],
                    ],
                ],
                [
                    'heading' => 'AI, Data & Cloud',
                    'sub' => 'Modern AI engineering, analytics & deployment skills.',
                    'programs' => [
                        ['sub' => 'ml', 'title' => 'AI & Machine Learning', 'desc' => 'Python, ML models, LLMs, RAG & Gemini API projects.', 'count' => $countMatching(['AI', 'Machine Learning'])],
                        ['sub' => 'data', 'title' => 'Data Science & SQL', 'desc' => 'Statistics, Pandas, SQL optimization & visualization.', 'count' => $countMatching(['Data Science'])],
                        ['sub' => 'cloud', 'title' => 'Cloud & DevOps', 'desc' => 'Docker, CI/CD pipelines & cloud deployment.', 'count' => $countMatching(['Cloud', 'DevOps'])],
                    ],
                ],
                [
                    'heading' => 'Security & Core Engineering',
                    'sub' => 'Foundational systems, Linux & cybersecurity skills.',
                    'programs' => [
                        ['sub' => 'cloud', 'title' => 'Cybersecurity & Networking', 'desc' => 'Ethical hacking basics, OWASP, firewalls & TLS.', 'count' => $countMatching(['Cyber', 'Security'])],
                        ['sub' => 'cloud', 'title' => 'Linux, Git & Shell Mastery', 'desc' => 'Production servers, SSH, cron & version control.', 'count' => $countMatching(['Linux'])],
                    ],
                ],
            ],
        ],
    ];

    $activePillar = $goalFilter !== '' ? ($pillars[$goalFilter] ?? null) : null;
    $showSubjects = $search !== '' || $sub !== '';
    $subTitleMap = [
        'mtech' => 'M.Tech / M.E. — Subjects',
        'btech' => 'B.Tech — Subjects',
        'bsc' => 'B.Sc (CS / IT) — Subjects',
        'bca' => 'BCA — Subjects',
        'mca' => 'MCA — Subjects',
        'msc' => 'M.Sc (CS / IT) — Subjects',
        'gate' => 'GATE CS & IT — Courses',
        'upsc' => 'State & PG Exams — Courses',
        'ssc' => 'NIMCET & NET — Courses',
        'banking' => 'IBPS SO & RRB JE (IT) — Courses',
        'web' => 'Software Development — Courses',
        'ml' => 'AI & Machine Learning — Courses',
        'dsa' => 'DSA & Coding Interviews — Courses',
        'data' => 'Data Science & SQL — Courses',
        'cloud' => 'Cloud, DevOps & Security — Courses',
    ];
@endphp

<main class="nb-dash min-h-[calc(100vh-96px)] flex flex-col justify-start py-8 sm:py-10 space-y-8">
    @if (session('status'))
        <div class="nb-alert nb-alert--success">{{ session('status') }}</div>
    @endif

    <div class="text-center max-w-2xl mx-auto space-y-2">
        @if ($showSubjects && $activePillar)
            <a href="{{ route('courses.explore', ['goal_type' => $goalFilter]) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#4255FF] hover:underline mb-1">
                ← Back to {{ $activePillar['title'] }}
            </a>
            <h1 class="nb-dash__title text-center">{{ $subTitleMap[$sub] ?? $activePillar['title'] }}</h1>
            <p class="nb-dash__sub text-center">Pick any subject below to open its full syllabus, unit weightage, videos &amp; PYQs.</p>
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

    {{-- LEVEL 1: Strictly 3 Clean Tall Category Cards --}}
    @if (! $activePillar && ! $showSubjects)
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

    {{-- LEVEL 3: Subjects Inside a Selected Program (or Search Results) --}}
    @elseif ($showSubjects)
        <form method="GET" action="{{ route('courses.explore') }}" class="nb-filter-bar">
            @if ($goalFilter !== '')
                <input type="hidden" name="goal_type" value="{{ $goalFilter }}">
            @endif
            @if ($sub !== '')
                <input type="hidden" name="sub" value="{{ $sub }}">
            @endif
            <input type="text" name="q" value="{{ $search }}" placeholder="Search subjects…" class="nb-input flex-1 min-w-[200px]">
            <button type="submit" class="nb-btn nb-btn--primary rounded-full px-5">Search</button>
        </form>

        @if ($publicCourses->isEmpty())
            <div class="nb-overview-card text-center py-12 space-y-3">
                <p class="text-base font-extrabold">Subjects for this program are coming soon</p>
                <p class="text-sm opacity-75 max-w-md mx-auto">Meanwhile, upload your syllabus PDF inside your private AI Notebook to study right away.</p>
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

    {{-- LEVEL 2: Clean Grouped Program Rows (ONLY Degree / Exam Cards — Subjects Open Inside!) --}}
    @else
        <div class="space-y-9">
            @foreach ($activePillar['rows'] as $row)
                <section class="space-y-4">
                    <div class="rounded-2xl border px-5 py-4 text-center space-y-1" style="background-color: var(--nb-brand-soft, #EEF0FF); border-color: var(--nb-border-strong, #CFD8F2);">
                        <h2 class="text-lg sm:text-xl font-extrabold">{{ $row['heading'] }}</h2>
                        <p class="text-xs sm:text-sm opacity-75">{{ $row['sub'] }}</p>
                    </div>

                    <div class="grid gap-5 md:grid-cols-3">
                        @foreach ($row['programs'] as $prog)
                            @php $isLive = $prog['count'] > 0; @endphp
                            @if ($isLive)
                                <a href="{{ route('courses.explore', ['goal_type' => $goalFilter, 'sub' => $prog['sub']]) }}"
                                   class="nb-overview-card flex flex-col justify-between gap-5 p-6 min-h-[185px] no-underline transition hover:border-[#4255FF] hover:shadow-md">
                                    <div class="space-y-2.5">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="nb-badge">{{ $prog['count'] }} {{ $prog['count'] === 1 ? 'subject' : 'subjects' }} live</span>
                                            <span class="nb-vis-pill nb-vis-pill--public">Free</span>
                                        </div>
                                        <h3 class="text-lg font-extrabold leading-snug">{{ $prog['title'] }}</h3>
                                        <p class="text-xs opacity-75 leading-relaxed">{{ $prog['desc'] }}</p>
                                    </div>
                                    <p class="text-xs font-bold text-[#4255FF] pt-3 border-t border-[#EDF0F7]">Open Subjects →</p>
                                </a>
                            @else
                                <div class="nb-overview-card flex flex-col justify-between gap-5 p-6 min-h-[185px] border-dashed">
                                    <div class="space-y-2.5">
                                        <span class="nb-badge nb-badge--muted">Coming Soon</span>
                                        <h3 class="text-lg font-extrabold leading-snug">{{ $prog['title'] }}</h3>
                                        <p class="text-xs opacity-70 leading-relaxed">{{ $prog['desc'] }}</p>
                                    </div>
                                    <div class="pt-3 border-t border-[#EDF0F7]">
                                        @auth
                                            <a href="{{ route('dashboard', ['create' => 1]) }}" class="text-xs font-bold text-[#4255FF] hover:underline">Build Private Notebook →</a>
                                        @else
                                            <a href="{{ route('register') }}" class="text-xs font-bold text-[#4255FF] hover:underline">Start with AI Notebook →</a>
                                        @endauth
                                    </div>
                                </div>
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
