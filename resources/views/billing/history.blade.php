{{-- START: billing/history.blade.php - Clean Blue & White Billing Ledger inside app-notebook shell --}}
@extends('layouts.app-notebook')

@section('title', 'Billing History — Mudgal-Study')

@section('content')
<main class="nb-dash space-y-6">
    @if (session('status'))
        <div class="nb-alert nb-alert--success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="nb-alert nb-alert--error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="nb-dash__head">
        <div class="flex items-start gap-3">
            <span class="nb-icon-badge {{ $user->isPro() ? 'nb-icon-badge--emerald' : '' }}">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
            </span>
            <div>
                <h1 class="nb-dash__title">
                    {{ $user->isPro() ? 'Pro Fellow Active' : 'Free Scholar Plan' }}
                </h1>
                <p class="nb-dash__sub">
                    @if ($user->isPro() && $user->plan_expires_at)
                        Valid until {{ $user->plan_expires_at->format('M d, Y') }}
                    @else
                        Upgrade anytime for unlimited PDF-mapped notebooks and priority Gemini generation.
                    @endif
                </p>
            </div>
        </div>
        <a href="{{ route('pricing') }}" class="nb-btn nb-btn--primary">Compare Plans →</a>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5">Order ID</th>
                        <th class="px-5 py-3.5">Gateway</th>
                        <th class="px-5 py-3.5">Payment ID</th>
                        <th class="px-5 py-3.5">Amount</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($transactions as $txn)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-3.5 font-mono text-xs text-slate-700">{{ $txn->order_id }}</td>
                            <td class="px-5 py-3.5 uppercase text-xs font-bold text-slate-700">{{ $txn->gateway }}</td>
                            <td class="px-5 py-3.5 font-mono text-xs text-slate-500">{{ $txn->payment_id ?? '—' }}</td>
                            <td class="px-5 py-3.5 font-bold text-[#2E3856]">{{ $txn->currency }} {{ number_format((float) $txn->amount, 2) }}</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $txn->status === 'paid' ? 'bg-[#ECFDF5] text-[#047857]' : 'bg-[#EEF0FF] text-[#4255FF]' }}">
                                    {{ strtoupper($txn->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-500">{{ $txn->created_at->format('M d, Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-sm text-slate-500 py-12">
                                No billing transactions recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>{{ $transactions->links() }}</div>
</main>
@endsection
{{-- END: billing/history.blade.php --}}
