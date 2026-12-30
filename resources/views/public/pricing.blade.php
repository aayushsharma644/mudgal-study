{{-- START: public/pricing.blade.php - Option A Notion Pricing 2-Column Matrix with INR/USD toggle & FAQ --}}
@extends('layouts.public')

@section('title', 'Pricing — Mudgal-Study')

@section('content')
@include('partials.site-header')

<main class="py-12 bg-[#F6F7FB]" x-data="{ currency: 'INR', openFaq: 0 }">
    <div class="sh-container space-y-10">
        {{-- Header & Currency Switch --}}
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div class="max-w-2xl space-y-2">
                <span class="ed-pill-amber">Simple Student Pricing</span>
                <h1 class="ed-display text-3xl sm:text-4xl font-extrabold text-[#2E3856]">Compare Free Scholar vs Pro Fellow</h1>
                <p class="text-sm text-[#586380]">Start free today. Upgrade only when you need unlimited PDF-mapped notebooks and higher AI quotas.</p>
            </div>

            <div class="inline-flex p-1 rounded-full bg-white border border-[#CFD8F2] shadow-sm">
                <button type="button" class="px-4 py-2 rounded-full text-xs font-bold transition"
                        :class="currency === 'INR' ? 'bg-[#4255FF] text-white' : 'text-[#2E3856]'"
                        @click="currency = 'INR'">INR (₹)</button>
                <button type="button" class="px-4 py-2 rounded-full text-xs font-bold transition"
                        :class="currency === 'USD' ? 'bg-[#4255FF] text-white' : 'text-[#2E3856]'"
                        @click="currency = 'USD'">USD ($)</button>
            </div>
        </div>

        {{-- Dedicated Feature Comparison Matrix --}}
        <div class="pricing-matrix-wrap border-[#CFD8F2] shadow-sm">
            <table class="pricing-matrix">
                <thead>
                    <tr>
                        <th class="w-1/2 text-[#2E3856]">Capability</th>
                        <th class="w-1/4">
                            <p class="text-base text-[#2E3856]">Free Scholar</p>
                            <p class="text-2xl font-extrabold text-[#4255FF] mt-1" x-text="currency === 'INR' ? '₹0' : '$0'"></p>
                            <p class="text-xs font-medium text-[#7A849E]">Forever free</p>
                        </th>
                        <th class="w-1/4 is-pro">
                            <p class="text-base text-[#2E3856]">Pro Fellow <span class="ed-pill-amber ml-1">Popular</span></p>
                            <p class="text-2xl font-extrabold text-[#10B981] mt-1" x-text="currency === 'INR' ? '₹499 / mo' : '$9 / mo'"></p>
                            <p class="text-xs font-medium text-[#7A849E]">30-day pass, cancel anytime</p>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="font-medium text-[#2E3856]">Active Notebooks &amp; Exam Tracks</td>
                        <td class="text-[#586380]">Up to 2</td>
                        <td class="is-pro font-bold text-[#047857]">Unlimited</td>
                    </tr>
                    <tr>
                        <td class="font-medium text-[#2E3856]">Title-Only AI Syllabus Roadmap</td>
                        <td class="font-bold text-[#10B981]">✓ Included</td>
                        <td class="is-pro font-bold text-[#047857]">✓ Included</td>
                    </tr>
                    <tr>
                        <td class="font-medium text-[#2E3856]">Syllabus + Past Paper PDF Priority Mapping</td>
                        <td class="text-[#7A849E]">Preview</td>
                        <td class="is-pro font-bold text-[#047857]">✓ Full PDF Parsing</td>
                    </tr>
                    <tr>
                        <td class="font-medium text-[#2E3856]">Hinglish, Hindi, Tamil &amp; 14+ Languages</td>
                        <td class="font-bold text-[#10B981]">✓ Included</td>
                        <td class="is-pro font-bold text-[#047857]">✓ Included</td>
                    </tr>
                    <tr>
                        <td class="font-medium text-[#2E3856]">Concept Maps + Offline Cache</td>
                        <td class="font-bold text-[#10B981]">✓ Included</td>
                        <td class="is-pro font-bold text-[#047857]">✓ Included</td>
                    </tr>
                    <tr>
                        <td class="font-medium text-[#2E3856]">Practice Quizzes &amp; Instant Explanations</td>
                        <td class="text-[#586380]">Daily quota</td>
                        <td class="is-pro font-bold text-[#047857]">✓ Unlimited</td>
                    </tr>
                    <tr>
                        <td class="font-medium text-[#2E3856]">Exam Weightage Charts</td>
                        <td class="text-[#7A849E]">Basic</td>
                        <td class="is-pro font-bold text-[#047857]">✓ Full Analytics</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>
                            <a href="{{ route('register') }}" class="ed-btn-outline w-full">Start Free</a>
                        </td>
                        <td class="is-pro">
                            <div class="flex flex-col gap-2">
                                <a href="{{ route('billing.checkout', ['plan' => 'pro', 'gateway' => 'razorpay']) }}" class="inline-flex items-center justify-center rounded-full px-4 py-2.5 text-sm font-bold text-white bg-[#10B981] hover:bg-[#059669] transition">Razorpay (₹499)</a>
                                <a href="{{ route('billing.checkout', ['plan' => 'pro', 'gateway' => 'stripe']) }}" class="ed-btn-outline w-full">Stripe ($9)</a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Compact FAQ Section --}}
        <section class="grid gap-6 lg:grid-cols-12 pt-4">
            <div class="lg:col-span-4 space-y-2">
                <p class="text-xs font-bold uppercase tracking-wider text-[#4255FF]">Questions</p>
                <h2 class="ed-display text-2xl font-extrabold text-[#2E3856]">Quick Billing FAQ</h2>
            </div>
            <div class="lg:col-span-8 space-y-3">
                <div class="border border-[#CFD8F2] rounded-2xl bg-white overflow-hidden">
                    <button type="button" class="w-full px-5 py-4 text-left font-bold text-sm text-[#2E3856] flex justify-between" @click="openFaq = openFaq === 0 ? -1 : 0">
                        <span>Can I use my own Gemini API key on the Free plan?</span><span>+</span>
                    </button>
                    <p x-show="openFaq === 0" class="px-5 pb-4 text-sm text-[#586380]">Yes. Save your personal Gemini key encrypted at rest inside Onboarding / Profile anytime.</p>
                </div>
                <div class="border border-[#CFD8F2] rounded-2xl bg-white overflow-hidden">
                    <button type="button" class="w-full px-5 py-4 text-left font-bold text-sm text-[#2E3856] flex justify-between" @click="openFaq = openFaq === 1 ? -1 : 1">
                        <span>Does my progress stay synced across phone and laptop?</span><span>+</span>
                    </button>
                    <p x-show="openFaq === 1" x-cloak class="px-5 pb-4 text-sm text-[#586380]">Yes. All topics, mastery statuses, and quiz attempts sync via MySQL, and opened lessons cache offline on each device.</p>
                </div>
            </div>
        </section>
    </div>
</main>

@include('partials.site-footer')
@endsection
{{-- END: public/pricing.blade.php --}}
