{{-- START: public/legal.blade.php - Option A Stripe Docs Reading Column --}}
@extends('layouts.public')

@section('title', $policy['title'] . ' — Mudgal-Study')

@section('content')
@include('partials.site-header')

<main class="py-12 bg-[#F6F7FB] min-h-[calc(100vh-140px)]">
    <div class="sh-container max-w-3xl space-y-6">
        <div class="space-y-2">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#7A849E] hover:text-[#4255FF] transition">
                ← Back to Home
            </a>
            <h1 class="ed-display text-3xl sm:text-4xl font-extrabold text-[#2E3856]">{{ $policy['title'] }}</h1>
            <p class="text-xs font-semibold text-[#7A849E]">Last updated: {{ $policy['updated'] }}</p>
        </div>

        <div class="bg-white border border-[#CFD8F2] rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
            @foreach ($policy['sections'] as $section)
                <section class="space-y-2">
                    <h2 class="text-base font-bold text-[#2E3856]">{{ $section['heading'] }}</h2>
                    <p class="text-sm leading-relaxed text-[#586380]">{{ $section['body'] }}</p>
                </section>
            @endforeach
        </div>
    </div>
</main>

@include('partials.site-footer')
@endsection
{{-- END: public/legal.blade.php --}}
