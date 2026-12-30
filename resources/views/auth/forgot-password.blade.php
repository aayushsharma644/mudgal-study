{{-- START: auth/forgot-password.blade.php - Option A Centered 380px Password Reset with Lucide Mail Icon (Tailwind v4) --}}
@extends('layouts.guest')

@section('title', 'Reset Password — Mudgal-Study')

@section('content')
<div class="space-y-6">
    <div class="space-y-1.5 text-center">
        <h1 class="ed-display text-2xl sm:text-3xl font-extrabold tracking-tight text-[#2E3856]">Reset your password</h1>
        <p class="text-sm text-[#586380]">Enter your email and we’ll send a secure reset link.</p>
    </div>

    @if (session('status'))
        <div class="p-3 rounded-xl bg-[#ECFDF5] border border-[#A7F3D0] text-[#047857] text-xs font-medium">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div class="space-y-1.5">
            <label for="email" class="block text-xs font-semibold text-[#2E3856]">Email address</label>
            <div class="relative">
                <svg class="w-4 h-4 text-[#7A849E] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="2" y="4" width="20" height="16" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                </svg>
                <input id="email"
                       name="email"
                       type="email"
                       value="{{ old('email') }}"
                       placeholder="you@example.com"
                       required
                       autofocus
                       autocomplete="email"
                       class="w-full h-11 rounded-xl border border-[#CFD8F2] bg-white pl-10 pr-3.5 text-sm text-[#2E3856] placeholder:text-[#7A849E] transition focus:border-[#4255FF] focus:outline-none focus:ring-4 focus:ring-[#4255FF]/15">
            </div>
        </div>

        <button type="submit"
                class="w-full h-11 rounded-full bg-gradient-to-b from-[#5365FF] to-[#4255FF] hover:brightness-105 text-white text-sm font-bold shadow-md shadow-[#4255FF]/25 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4255FF] focus-visible:ring-offset-2">
            Send Password Reset Link →
        </button>
    </form>

    <p class="text-xs text-[#586380] text-center">
        Remembered your password?
        <a href="{{ route('login') }}" class="font-semibold text-[#4255FF] hover:text-[#3444D9] transition">Sign in</a>
    </p>
</div>
@endsection
{{-- END: auth/forgot-password.blade.php --}}
