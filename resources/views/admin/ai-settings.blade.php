{{-- START: admin/ai-settings.blade.php - Unified Blue & White Gemini Settings inside app-notebook shell --}}
@extends('layouts.app-admin')

@section('title', 'AI Settings — Admin Console')

@section('content')
<main class="nb-dash space-y-6">
    <div class="nb-dash__head">
        <div>
            <h1 class="nb-dash__title">AI &amp; API Settings</h1>
            <p class="nb-dash__sub">Monitor configured API integrations and tune default Gemini parameters.</p>
        </div>
    </div>

    @if (session('status'))
        <div class="nb-alert nb-alert--success">{{ session('status') }}</div>
    @endif

    <div class="max-w-2xl space-y-4">
        <div class="grid gap-3 sm:grid-cols-3">
            <div class="p-3.5 rounded-xl bg-white border border-[#E2E7F0] text-xs space-y-1.5">
                <p class="font-bold text-[#2E3856]">Gemini API Key</p>
                <span class="inline-block px-2 py-0.5 rounded-full font-bold {{ $settings['key_configured'] ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                    {{ $settings['key_configured'] ? 'Configured' : 'Missing' }}
                </span>
            </div>
            <div class="p-3.5 rounded-xl bg-white border border-[#E2E7F0] text-xs space-y-1.5">
                <p class="font-bold text-[#2E3856]">YouTube Data API v3</p>
                <span class="inline-block px-2 py-0.5 rounded-full font-bold {{ $settings['youtube_configured'] ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                    {{ $settings['youtube_configured'] ? 'Configured' : 'Missing' }}
                </span>
            </div>
            <div class="p-3.5 rounded-xl bg-white border border-[#E2E7F0] text-xs space-y-1.5">
                <p class="font-bold text-[#2E3856]">Google OAuth Login</p>
                <span class="inline-block px-2 py-0.5 rounded-full font-bold {{ $settings['google_oauth_configured'] ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                    {{ $settings['google_oauth_configured'] ? 'Configured' : 'Missing' }}
                </span>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.ai-settings.update') }}" class="bg-white border border-slate-200 rounded-2xl p-6 space-y-4 shadow-sm">
            @csrf

            <div>
                <label for="model" class="nb-label">Default Gemini Model</label>
                <input id="model" name="model" type="text" value="{{ old('model', $settings['model']) }}" class="nb-input" required>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="timeout" class="nb-label">Timeout (seconds)</label>
                    <input id="timeout" name="timeout" type="number" min="15" max="180" value="{{ old('timeout', $settings['timeout']) }}" class="nb-input" required>
                </div>
                <div>
                    <label for="daily_free_limit" class="nb-label">Daily Free-Tier Quota</label>
                    <input id="daily_free_limit" name="daily_free_limit" type="number" min="1" max="500" value="{{ old('daily_free_limit', $settings['daily_free_limit']) }}" class="nb-input" required>
                </div>
            </div>

            <div class="flex justify-end pt-3 border-t border-slate-100">
                <button type="submit" class="nb-btn nb-btn--primary">Save Settings</button>
            </div>
        </form>
    </div>
</main>
@endsection
{{-- END: admin/ai-settings.blade.php --}}
