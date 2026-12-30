{{-- START: admin/dashboard.blade.php - Unified Blue & White Admin Console inside app-notebook shell --}}
@extends('layouts.app-admin')

@section('title', 'Admin Console — Mudgal-Study')

@section('content')
<main class="nb-dash space-y-6">
    <div class="nb-dash__head">
        <div>
            <h1 class="nb-dash__title">Platform Overview</h1>
            <p class="nb-dash__sub">Live users, revenue, cached lessons, and AI usage across Mudgal-Study.</p>
        </div>
    </div>

    <section class="nb-kpi-row">
        <div class="nb-kpi">
            <div class="nb-kpi-head">
                <p class="nb-kpi__label">Total Users</p>
                <span class="nb-icon-badge"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg></span>
            </div>
            <p class="nb-kpi__value">{{ $kpis['users'] }}</p>
            <p class="text-xs font-semibold text-[#059669] mt-1">{{ $kpis['pro_users'] }} active Pro</p>
        </div>
        <div class="nb-kpi">
            <div class="nb-kpi-head">
                <p class="nb-kpi__label">Notebooks Built</p>
                <span class="nb-icon-badge"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg></span>
            </div>
            <p class="nb-kpi__value">{{ $kpis['courses'] }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ $kpis['lessons_cached'] }} cached lessons</p>
        </div>
        <div class="nb-kpi">
            <div class="nb-kpi-head">
                <p class="nb-kpi__label">Verified Revenue</p>
                <span class="nb-icon-badge nb-icon-badge--emerald"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg></span>
            </div>
            <p class="nb-kpi__value">₹{{ number_format($kpis['revenue_inr'], 0) }}</p>
            <p class="text-xs text-slate-500 mt-1">+ ${{ number_format($kpis['revenue_usd'], 2) }} USD</p>
        </div>
        <div class="nb-kpi">
            <div class="nb-kpi-head">
                <p class="nb-kpi__label">Est. Gemini Calls</p>
                <span class="nb-icon-badge nb-icon-badge--amber"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg></span>
            </div>
            <p class="nb-kpi__value">{{ number_format($kpis['api_calls_est']) }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ $kpis['quiz_attempts'] }} quiz attempts</p>
        </div>
    </section>

    <section class="space-y-3">
        <h2 class="text-base font-extrabold text-[#2E3856]">Recent Transactions</h2>
        <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <th class="px-5 py-3.5">User</th>
                            <th class="px-5 py-3.5">Order ID</th>
                            <th class="px-5 py-3.5">Gateway</th>
                            <th class="px-5 py-3.5">Amount</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($recentTransactions as $txn)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-5 py-3.5 font-semibold text-[#2E3856]">{{ $txn->user?->name ?? 'Deleted' }}</td>
                                <td class="px-5 py-3.5 font-mono text-xs text-slate-600">{{ $txn->order_id }}</td>
                                <td class="px-5 py-3.5 uppercase text-xs font-bold text-slate-600">{{ $txn->gateway }}</td>
                                <td class="px-5 py-3.5 font-bold text-[#2E3856]">{{ $txn->currency }} {{ number_format((float) $txn->amount, 2) }}</td>
                                <td class="px-5 py-3.5"><span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $txn->status === 'paid' ? 'bg-[#ECFDF5] text-[#047857]' : 'bg-[#EEF0FF] text-[#4255FF]' }}">{{ strtoupper($txn->status) }}</span></td>
                                <td class="px-5 py-3.5 text-xs text-slate-500">{{ $txn->created_at->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-sm text-slate-500 py-10">No transactions yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>
@endsection
{{-- END: admin/dashboard.blade.php --}}
