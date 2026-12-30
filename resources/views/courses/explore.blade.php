{{-- START: courses/explore.blade.php - Pure Official Courses Catalog (No Community Notebooks, No Forks, Clean Track Chips) --}}
@extends(auth()->check() ? 'layouts.app-notebook' : 'layouts.public', auth()->check() ? ['switcherCourses' => $userCourses] : [])

@section('title', 'Explore Courses — Mudgal-Study')

@section('content')
@guest
    @include('partials.site-header')
@endguest
<main class="nb-dash space-y-5">
    @if (session('status'))
        <div class="nb-alert nb-alert--success">{{ session('status') }}</div>
    @endif

    <div class="nb-dash__head mb-0">
        <div>
            <h1 class="nb-dash__title">Explore Courses</h1>
            <p class="nb-dash__sub">Structured official courses for M.Tech / M.E. First Semester, B.Tech, and Competitive Exams — free for every student.</p>
        </div>
        @auth
            <a href="{{ route('my-courses.index') }}" class="nb-btn rounded-full">My Courses →</a>
        @else
            <a href="{{ route('register') }}" class="ed-btn-primary">Create Free Account →</a>
        @endauth
    </div>

    {{-- Clean Track Filter Chips --}}
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('courses.explore') }}"
           class="nb-btn nb-btn--sm rounded-full px-4 {{ $track === '' && $goalFilter === '' ? 'nb-btn--primary' : '' }}">All Courses</a>
        <a href="{{ route('courses.explore', ['track' => 'mtech-sem1']) }}"
           class="nb-btn nb-btn--sm rounded-full px-4 {{ $track === 'mtech-sem1' ? 'nb-btn--primary' : '' }}">M.Tech / M.E. First Semester</a>
        <a href="{{ route('courses.explore', ['track' => 'btech']) }}"
           class="nb-btn nb-btn--sm rounded-full px-4 {{ $track === 'btech' ? 'nb-btn--primary' : '' }}">B.Tech</a>
        <a href="{{ route('courses.explore', ['track' => 'gate']) }}"
           class="nb-btn nb-btn--sm rounded-full px-4 {{ $track === 'gate' ? 'nb-btn--primary' : '' }}">GATE &amp; ESE</a>
    </div>

    {{-- Search & Sort Bar --}}
    <form method="GET" action="{{ route('courses.explore') }}" class="nb-filter-bar">
        @if ($track !== '')
            <input type="hidden" name="track" value="{{ $track }}">
        @endif
        <input type="text"
               name="q"
               value="{{ $search }}"
               placeholder="Search courses (e.g., CSME 101A, Machine Learning, DBMS)…"
               class="nb-input flex-1 min-w-[200px]">

        <select name="sort" aria-label="Sort courses" class="nb-select w-auto min-w-[160px]">
            <option value="newest" @selected($sort === 'newest')>Alphabetical</option>
            <option value="lessons" @selected($sort === 'lessons')>Most Lessons</option>
        </select>

        <button type="submit" class="nb-btn nb-btn--primary rounded-full px-5">Search</button>
    </form>

    {{-- Official Courses Grid --}}
    @if ($publicCourses->isEmpty())
        <div class="nb-overview-card text-center py-12 space-y-2">
            <p class="text-base font-bold">No courses matched your filter</p>
            <p class="text-sm opacity-75">Try clearing your search or switch to All Courses.</p>
            <div class="pt-2">
                <a href="{{ route('courses.explore') }}" class="nb-btn nb-btn--primary nb-btn--sm rounded-full px-5">Show All Courses</a>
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
</main>
@endsection
{{-- END: courses/explore.blade.php --}}
