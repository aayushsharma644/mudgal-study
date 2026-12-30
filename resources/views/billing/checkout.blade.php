{{-- START: billing/checkout.blade.php - Clean Blue & White Checkout inside app-notebook shell --}}
@extends('layouts.app-notebook')

@section('title', 'Checkout — ' . $plan['name'])

@section('content')
<main class="nb-dash max-w-4xl">
    <div class="mb-6">
        <a href="{{ route('pricing') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#7A849E] hover:text-[#4255FF] transition">
            ← Back to Pricing
        </a>
        <h1 class="nb-dash__title mt-2">Complete Your Upgrade</h1>
        <p class="nb-dash__sub">Secure payment verification for <strong>{{ $plan['name'] }}</strong>.</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-12 items-start">
        {{-- Order Summary Card --}}
        <aside class="lg:col-span-5 bg-white border border-slate-200 rounded-2xl p-6 space-y-5 shadow-sm">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Order Receipt</span>
                <span class="px-2.5 py-0.5 rounded-full bg-[#EEF0FF] text-[#4255FF] text-[11px] font-bold">{{ strtoupper($gateway) }}</span>
            </div>

            <div>
                <h2 class="text-xl font-extrabold text-[#2E3856]">{{ $plan['name'] }}</h2>
                <p class="text-xs text-slate-500 font-mono mt-1">Order: {{ $transaction->order_id }}</p>
            </div>

            <div class="py-4 border-y border-dashed border-slate-200 flex items-center justify-between">
                <span class="text-sm font-semibold text-slate-600">30-Day Subscription</span>
                <span class="text-2xl font-extrabold text-[#10B981]">
                    {{ $transaction->currency }} {{ number_format((float) $transaction->amount, 2) }}
                </span>
            </div>

            <ul class="space-y-2 text-xs text-slate-600">
                @foreach ($plan['features'] as $feature)
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-[#059669] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>{{ $feature }}</span>
                    </li>
                @endforeach
            </ul>
        </aside>

        {{-- Payment Verification Form --}}
        <section class="lg:col-span-7 bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-5 shadow-sm">
            <div>
                <h2 class="text-lg font-extrabold text-[#2E3856]">Verify Payment</h2>
                <p class="text-xs text-slate-500 mt-1">Submit your {{ ucfirst($gateway) }} payment ID and signature to unlock Pro Fellow immediately.</p>
            </div>

            <form method="POST" action="{{ route('billing.verify') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="order_id" value="{{ $transaction->order_id }}">
                <input type="hidden" name="gateway" value="{{ $gateway }}">

                <div>
                    <label for="payment_id" class="nb-label">Payment ID</label>
                    <input id="payment_id" name="payment_id" type="text" placeholder="pay_..." class="nb-input" required>
                </div>

                <div>
                    <label for="signature" class="nb-label">HMAC Signature <span class="font-normal text-slate-400">(Optional in local sandbox)</span></label>
                    <input id="signature" name="signature" type="text" placeholder="sha256 signature" class="nb-input">
                </div>

                <button type="submit"
                        class="w-full h-11 rounded-full bg-[#10B981] hover:bg-[#059669] text-white text-sm font-bold shadow-sm transition">
                    Verify &amp; Activate Pro Fellow →
                </button>
            </form>
        </section>
    </div>
</main>
@endsection
{{-- END: billing/checkout.blade.php --}}
