{{-- START: auth/login.blade.php - Option A Centered 380px Sign-In with Lucide Prefix Icons (Tailwind v4) --}}
@extends('layouts.guest')

@section('title', 'Sign In — Mudgal-Study')

@section('content')
<div class="space-y-5" x-data="{ showPw: false }">
    <div class="space-y-1.5 text-center">
        <h1 class="ed-display text-2xl sm:text-3xl font-extrabold tracking-tight text-[#2E3856]">Welcome back</h1>
        <p class="text-sm text-[#586380]">Sign in to continue studying inside your notebooks.</p>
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

    @include('partials.social-login-buttons')

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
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
                       autocomplete="username"
                       class="w-full h-11 rounded-xl border border-[#CFD8F2] bg-white pl-10 pr-3.5 text-sm text-[#2E3856] placeholder:text-[#7A849E] transition focus:border-[#4255FF] focus:outline-none focus:ring-4 focus:ring-[#4255FF]/15">
            </div>
        </div>

        <div class="space-y-1.5">
            <div class="flex items-center justify-between">
                <label for="password" class="block text-xs font-semibold text-[#2E3856]">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#4255FF] hover:text-[#3444D9] transition">
                        Forgot password?
                    </a>
                @endif
            </div>
            <div class="relative">
                <svg class="w-4 h-4 text-[#7A849E] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
                <input id="password"
                       name="password"
                       :type="showPw ? 'text' : 'password'"
                       placeholder="Enter your password"
                       required
                       autocomplete="current-password"
                       class="w-full h-11 rounded-xl border border-[#CFD8F2] bg-white pl-10 pr-11 text-sm text-[#2E3856] placeholder:text-[#7A849E] transition focus:border-[#4255FF] focus:outline-none focus:ring-4 focus:ring-[#4255FF]/15">
                <button type="button"
                        @click="showPw = !showPw"
                        aria-label="Toggle password visibility"
                        class="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full grid place-items-center text-[#7A849E] hover:text-[#2E3856] hover:bg-[#EDF0F7] transition">
                    <svg x-show="!showPw" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                    <svg x-show="showPw" x-cloak class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                </button>
            </div>
        </div>

        <label class="inline-flex items-center gap-2 text-xs text-[#586380] cursor-pointer select-none">
            <input type="checkbox"
                   name="remember"
                   class="w-4 h-4 rounded border-[#CFD8F2] text-[#4255FF] focus:ring-[#4255FF]">
            <span>Keep me signed in</span>
        </label>

        <button type="submit"
                class="w-full h-11 rounded-full bg-gradient-to-b from-[#5365FF] to-[#4255FF] hover:brightness-105 text-white text-sm font-bold shadow-md shadow-[#4255FF]/25 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4255FF] focus-visible:ring-offset-2">
            Sign In →
        </button>
    </form>

    <div class="space-y-2 text-center">
        <p class="text-xs text-[#586380]">
            Don’t have an account?
            <a href="{{ route('register') }}" class="font-semibold text-[#4255FF] hover:text-[#3444D9] transition">Create free account</a>
        </p>
        <p class="text-[11px] text-[#7A849E]">
            By continuing, you agree to our
            <a href="{{ route('legal', 'terms') }}" class="underline hover:text-[#2E3856]">Terms</a> and
            <a href="{{ route('legal', 'privacy') }}" class="underline hover:text-[#2E3856]">Privacy Policy</a>.
        </p>
    </div>
</div>
@endsection
{{-- END: auth/login.blade.php --}}
