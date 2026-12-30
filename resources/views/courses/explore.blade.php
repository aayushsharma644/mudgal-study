{{-- START: courses/explore.blade.php - 3-Pillar Official Courses Catalog (University Exams | Government Exams | Professional Courses) --}}
@extends(auth()->check() ? 'layouts.app-notebook' : 'layouts.public', auth()->check() ? ['switcherCourses' => $userCourses] : [])

@section('title', 'Courses — Mudgal-Study')

@section('content')
@guest
    @include('partials.site-header')
@endguest

@php
    $pillars = [
        'university_exam' => [
            'title' => 'University Exams',
            'subtitle' => 'B.Tech · M.Tech / M.E. · B.Sc · M.Sc · Computer Science',
            'count' => (int) ($pillarCounts['university_exam'] ?? 0),
            'subs' => [
                'mtech' => 'M.Tech / M.E.',
                'btech' => 'B.Tech',
                'bsc' => 'B.Sc',
                'msc' => 'M.Sc',
                'cs' => 'Computer Science',
            ],
            'icon' => '<path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path>',
        ],
        'competitive_exam' => [
            'title' => 'Government & Competitive Exams',
            'subtitle' => 'GATE & ESE · UPSC · SSC · RRB JE · Banking',
            'count' => (int) ($pillarCounts['competitive_exam'] ?? 0),
            'subs' => [
                'gate' => 'GATE & ESE',
                'upsc' => 'UPSC & State PSC',
                'ssc' => 'SSC CGL',
                'rrb' => 'RRB JE',
                'banking' => 'Banking',
            ],
            'icon' => '<path d="M3 21h18"></path><path d="M5 21V7l7-4 7 4v14"></path><path d="M9 21v-6h6v6"></path>',
        ],
        'skill_mastery' => [
            'title' => 'Professional Courses',
            'subtitle' => 'Full-Stack Dev · AI / ML · DSA · Data Science · Cloud',
            'count' => (int) ($pillarCounts['skill_mastery'] ?? 0),
            'subs' => [
                'web' => 'Full-Stack Dev',
                'ml' => 'AI & ML',
                'dsa' => 'DSA & Placement',
                'data' => 'Data Science',
                'cloud' => 'Cloud & DevOps',
            ],
            'icon' => '<polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline>',
        ],
    ];
    $activePillar = $goalFilter !== '' ? ($pillars[$goalFilter] ?? null) : null;
    $showListing = $activePillar !== null || $search !== '';
@endphp

<main class="nb-dash min-h-[calc(100vh-96px)] flex flex-col justify-start py-8 sm:py-10 space-y-8">
    @if (session('status'))
        <div class="nb-alert nb-alert--success">{{ session('status') }}</div>
    @endif

    <div class="nb-dash__head mb-0">
        <div class="space-y-1">
            @if ($activePillar)
                <a href="{{ route('courses.explore') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#4255FF] hover:underline mb-1">
                    ← All 3 Categories
                </a>
                <h1 class="nb-dash__title">{{ $activePillar['title'] }}</h1>
                <p class="nb-dash__sub">{{ $activePillar['subtitle'] }}</p>
            @else
                <h1 class="nb-dash__title">Courses</h1>
                <p class="nb-dash__sub">Choose a category to explore structured courses with lectures, notes, PYQs, and certificates.</p>
            @endif
        </div>

        @auth
            <a href="{{ route('my-courses.index') }}" class="nb-btn rounded-full shrink-0">My Courses →</a>
        @else
            <a href="{{ route('register') }}" class="ed-btn-primary shrink-0">Create Free Account →</a>
        @endauth
    </div>

    {{-- LEVEL 1: Strictly 3 Clean Category Cards --}}
    @if (! $showListing)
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
                            @foreach (array_slice($pillar['subs'], 0, 4) as $subLabel)
                                <span class="nb-badge nb-badge--muted">{{ $subLabel }}</span>
                            @endforeach
                        </div>
                        <p class="text-xs font-bold text-[#4255FF]">Browse category →</p>
                    </div>
                </a>
            @endforeach
        </section>

        {{-- Quick Search Bar below the 3 Pillars --}}
        <form method="GET" action="{{ route('courses.explore') }}" class="nb-filter-bar">
            <input type="text"
                   name="q"
                   value="{{ $search }}"
                   placeholder="Or search any course directly (e.g., CSME 101A, Machine Learning, DBMS, GATE)…"
                   class="nb-input flex-1 min-w-[200px]">
            <button type="submit" class="nb-btn nb-btn--primary rounded-full px-5">Search</button>
        </form>

        {{-- How Official Courses Work Strip (gives balanced vertical rhythm) --}}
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
    @else
        {{-- LEVEL 2: Sub-Category Chips + Matching Official Courses --}}
        @if ($activePillar)
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('courses.explore', ['goal_type' => $goalFilter]) }}"
                   class="nb-btn nb-btn--sm rounded-full px-4 {{ $sub === '' ? 'nb-btn--primary' : '' }}">All</a>
                @foreach ($activePillar['subs'] as $subKey => $subLabel)
                    <a href="{{ route('courses.explore', ['goal_type' => $goalFilter, 'sub' => $subKey]) }}"
                       class="nb-btn nb-btn--sm rounded-full px-4 {{ $sub === $subKey ? 'nb-btn--primary' : '' }}">{{ $subLabel }}</a>
                @endforeach
            </div>
        @endif

        <form method="GET" action="{{ route('courses.explore') }}" class="nb-filter-bar">
            @if ($goalFilter !== '')
                <input type="hidden" name="goal_type" value="{{ $goalFilter }}">
            @endif
            @if ($sub !== '')
                <input type="hidden" name="sub" value="{{ $sub }}">
            @endif
            <input type="text"
                   name="q"
                   value="{{ $search }}"
                   placeholder="Search inside {{ $activePillar ? $activePillar['title'] : 'Courses' }}…"
                   class="nb-input flex-1 min-w-[200px]">

            <select name="sort" aria-label="Sort courses" class="nb-select w-auto min-w-[155px]">
                <option value="newest" @selected($sort === 'newest')>Alphabetical</option>
                <option value="lessons" @selected($sort === 'lessons')>Most Lessons</option>
            </select>

            <button type="submit" class="nb-btn nb-btn--primary rounded-full px-5">Search</button>
        </form>

        @if ($publicCourses->isEmpty())
            <div class="nb-overview-card text-center py-12 space-y-3">
                <p class="text-base font-extrabold">Courses for this category are coming soon</p>
                <p class="text-sm opacity-75 max-w-md mx-auto">In the meantime, upload your syllabus PDF inside your private AI Notebook to generate a complete custom study plan right away.</p>
                <div class="flex flex-wrap justify-center gap-2 pt-1">
                    <a href="{{ route('courses.explore') }}" class="nb-btn nb-btn--sm rounded-full px-4">← Back to Categories</a>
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
                    @php
                        $badgeLabel = str_contains($pub->title, 'CSME') ? 'M.Tech / M.E. Sem 1' : $pub->goal_type_label;
                    @endphp
                    <article class="nb-card">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="nb-badge">{{ $badgeLabel }}</span>
                                <span class="nb-vis-pill nb-vis-pill--public">
                                    {{ $pub->price_inr > 0 ? '₹' . number_format($pub->price_inr) : 'Free' }}
                                </span>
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
                                <span class="nb-badge nb-badge--muted">{{ (int) $pub->enrollments_count }} enrolled</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 pt-3 border-t border-[#EDF0F7]">
                            <a href="{{ route('courses.show', $pub) }}" class="nb-btn nb-btn--sm rounded-full flex-1 justify-center">View Course →</a>
                            @auth
                                @if ($pub->user_id === auth()->id())
                                    <a href="{{ route('courses.learn', $pub) }}" class="nb-btn nb-btn--primary nb-btn--sm rounded-full flex-1 justify-center">Open →</a>
                                @else
                                    <form method="POST" action="{{ route('courses.enroll', $pub) }}" class="flex-1">
                                        @csrf
                                        <button type="submit" class="nb-btn nb-btn--primary nb-btn--sm rounded-full w-full">
                                            Enroll Free →
                                        </button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="nb-btn nb-btn--primary nb-btn--sm rounded-full flex-1 justify-center">Enroll Free →</a>
                            @endauth
                        </div>
                    </article>
                @endforeach
            </section>

            <div class="mt-6">
                {{ $publicCourses->links() }}
            </div>
        @endif
    @endif
</main>

@guest
    @include('partials.site-footer')
@endguest
@endsection
{{-- END: courses/explore.blade.php --}}
