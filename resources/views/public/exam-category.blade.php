{{-- START: public/exam-category.blade.php - Option A Khan Academy Archetype (Slim Banner + Subject Accordion + PYQ Tags) --}}
@extends('layouts.public')

@section('title', $category['name'] . ' Preparation — Mudgal-Study')

@section('content')
@include('partials.site-header')

<main class="bg-[#F6F7FB] py-10" x-data="{ openSubject: 0 }">
    <div class="sh-container space-y-10">
        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-xs font-semibold text-[#7A849E]" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-[#4255FF] transition">Home</a>
            <span>/</span>
            <span class="text-[#2E3856]">{{ $category['name'] }}</span>
        </nav>

        {{-- Slim Periwinkle Exam Banner --}}
        <section class="rounded-2xl bg-gradient-to-br from-[#E6ECFF] via-[#EAEFFD] to-white border border-[#CFD8F2] p-6 sm:p-9 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8 shadow-sm">
            <div class="max-w-2xl space-y-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EEF0FF] border border-[#C7D2F0] text-[#2F3EC2] text-xs font-bold">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><path d="M12 6v6l4 2"></path></svg>
                        <span>{{ $category['languages'] }}</span>
                    </span>
                    <span class="inline-flex px-2.5 py-1 rounded-full bg-[#FFFBEB] border border-[#FDE68A] text-[#B45309] text-xs font-bold">PYQ Ready</span>
                </div>
                <h1 class="ed-display text-3xl sm:text-4xl font-extrabold text-[#2E3856] leading-tight">
                    {{ $category['name'] }}
                </h1>
                <p class="text-base text-[#586380] leading-relaxed">
                    {{ $category['tagline'] }}
                </p>
                <div class="flex flex-wrap gap-3 pt-1">
                    @auth
                        <a href="{{ route('dashboard', ['create' => 1]) }}" class="ed-btn-primary">Create {{ $category['name'] }} Notebook →</a>
                    @else
                        <a href="{{ route('register') }}" class="ed-btn-primary">Start Free Prep →</a>
                    @endauth
                    <a href="{{ route('courses.explore') }}?q={{ urlencode($category['name']) }}" class="ed-btn-outline">Browse Public Notebooks</a>
                </div>
            </div>

            <div class="grid gap-3 sm:grid-cols-3 lg:grid-cols-1 lg:w-80 shrink-0">
                @foreach ($category['pattern'] as $item)
                    <div class="p-3.5 rounded-xl bg-white border border-[#CFD8F2] flex items-start gap-3">
                        <span class="w-8 h-8 rounded-lg bg-[#EEF0FF] text-[#4255FF] grid place-items-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        </span>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wide text-[#7A849E]">{{ $item['label'] }}</p>
                            <p class="text-sm font-bold text-[#2E3856]">{{ $item['value'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Expandable Subject Accordion (Khan Academy Style) --}}
        <section class="space-y-4">
            <div class="flex items-end justify-between gap-4">
                <h2 class="ed-display text-2xl font-extrabold text-[#2E3856]">Core Subjects Covered</h2>
                <span class="text-xs font-semibold text-[#7A849E]">{{ count($category['subjects']) }} subjects</span>
            </div>
            <div class="bg-white border border-[#CFD8F2] rounded-2xl divide-y divide-[#EDF0F7] overflow-hidden shadow-sm">
                @foreach ($category['subjects'] as $idx => $subject)
                    <div>
                        <button type="button"
                                class="w-full px-5 py-4 flex items-center justify-between gap-3 text-left hover:bg-[#F6F7FB] transition"
                                @click="openSubject = openSubject === {{ $idx }} ? -1 : {{ $idx }}"
                                :aria-expanded="(openSubject === {{ $idx }}).toString()">
                            <span class="flex items-center gap-3 min-w-0">
                                <span class="w-8 h-8 rounded-lg bg-[#EEF0FF] text-[#4255FF] grid place-items-center shrink-0 text-xs font-extrabold">
                                    {{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="font-bold text-sm text-[#2E3856] truncate">{{ $subject }}</span>
                            </span>
                            <span class="flex items-center gap-2 shrink-0">
                                <span class="hidden sm:inline-flex px-2 py-0.5 rounded-full bg-[#FFFBEB] text-[#B45309] text-[11px] font-bold">PYQ</span>
                                <svg class="w-4 h-4 text-[#7A849E] transition-transform" :class="openSubject === {{ $idx }} ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                            </span>
                        </button>
                        <div x-show="openSubject === {{ $idx }}" x-cloak class="px-5 pb-4 pt-1 bg-[#F6F7FB] text-sm text-[#586380] flex flex-wrap items-center justify-between gap-3">
                            <span>Upload your {{ $subject }} syllabus or past paper PDF to generate visual notes, flashcards, and quick quizzes.</span>
                            <a href="{{ route('register') }}" class="text-xs font-bold text-[#4255FF] hover:underline whitespace-nowrap">Start Notebook →</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Recommended Study Tracks --}}
        <section class="space-y-4">
            <h2 class="ed-display text-2xl font-extrabold text-[#2E3856]">Recommended Study Tracks</h2>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($category['related_tracks'] as $track)
                    <a href="{{ route('tracks.show', $track['slug']) }}" class="group p-5 rounded-2xl bg-white border border-[#CFD8F2] hover:border-[#4255FF] hover:shadow-md hover:-translate-y-0.5 transition duration-200 flex flex-col justify-between gap-4">
                        <div class="space-y-2">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full bg-[#ECFDF5] text-[#047857] text-[11px] font-bold">{{ $track['lang'] }}</span>
                            <h3 class="text-base font-extrabold text-[#2E3856] group-hover:text-[#4255FF] transition">{{ $track['title'] }}</h3>
                            <p class="text-xs font-medium text-[#7A849E]">{{ $track['meta'] }}</p>
                        </div>
                        <span class="inline-flex items-center gap-1 text-xs font-bold text-[#4255FF]">
                            View Syllabus Roadmap →
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
</main>

@include('partials.site-footer')
@endsection
{{-- END: public/exam-category.blade.php --}}
