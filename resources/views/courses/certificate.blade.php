{{-- START: courses/certificate.blade.php - Printable Mudgal-Study Course Completion Certificate --}}
@extends('layouts.app-notebook', ['switcherCourses' => $switcherCourses])

@section('title', 'Certificate — ' . $course->title)

@section('content')
<main class="nb-dash space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('my-courses.index') }}" class="nb-btn nb-btn--sm rounded-full">← Back to My Courses</a>
        @if ($percent >= 100)
            <button type="button" class="nb-btn nb-btn--primary nb-btn--sm rounded-full px-4" onclick="window.print()">Print / Save PDF</button>
        @endif
    </div>

    @if ($percent < 100)
        <div class="nb-overview-card text-center py-10 space-y-3">
            <h1 class="text-xl font-extrabold">Certificate Locked ({{ $percent }}% Complete)</h1>
            <p class="text-sm opacity-75">Complete all {{ $totalTopics }} lessons in <strong>{{ $course->title }}</strong> to unlock your official certificate. ({{ $masteredTopics }} done so far.)</p>
            <a href="{{ route('study.show', $course) }}" class="nb-btn nb-btn--primary rounded-full px-5">Continue Learning →</a>
        </div>
    @else
        <section class="nb-overview-card p-8 sm:p-12 text-center space-y-5 border-2 border-[#4255FF] rounded-2xl">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#EEF0FF] text-[#2F3EC2] text-xs font-extrabold uppercase tracking-widest">
                Mudgal-Study · Certificate of Completion
            </div>

            <div class="space-y-2 pt-2">
                <p class="text-sm opacity-70">This certifies that</p>
                <h1 class="text-3xl sm:text-4xl font-extrabold">{{ $user->name }}</h1>
                <p class="text-sm opacity-75">has successfully completed all {{ $totalTopics }} lessons of</p>
                <h2 class="text-xl sm:text-2xl font-extrabold text-[#4255FF]">{{ $course->title }}</h2>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-6 pt-6 border-t border-[#E2E7F0] text-xs opacity-75">
                <div>
                    <p class="font-bold uppercase tracking-wide">Instructor</p>
                    <p class="mt-0.5">{{ $course->user?->name ?? 'Mudgal-Study Faculty' }}</p>
                </div>
                <div>
                    <p class="font-bold uppercase tracking-wide">Date Issued</p>
                    <p class="mt-0.5">{{ $issuedAt->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="font-bold uppercase tracking-wide">Certificate ID</p>
                    <p class="mt-0.5 font-mono font-bold">{{ $certificateId }}</p>
                </div>
            </div>
        </section>
    @endif
</main>
@endsection
{{-- END: courses/certificate.blade.php --}}
