{{-- START: auth/register.blade.php - Option A Centered 380px Sign-Up with Lucide Prefix Icons (Tailwind v4) --}}
@extends('layouts.guest')

@section('title', 'Create Free Account — Mudgal-Study')

@section('content')
<div class="space-y-5" x-data="{ showPw: false, pw: '' }">
    <div class="space-y-1.5 text-center">
        <h1 class="ed-display text-2xl sm:text-3xl font-extrabold tracking-tight text-[#2E3856]">Create your free account</h1>
        <p class="text-sm text-[#586380]">Start building personalized AI notebooks in seconds.</p>
    </div>

    @if ($errors->any())
        <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @include('partials.social-login-buttons')

    <form method="POST" action="{{ route('register') }}" class="space-y-3.5">
        @csrf

        <div class="space-y-1">
            <label for="name" class="block text-xs font-semibold text-[#2E3856]">Full name</label>
            <div class="relative">
                <svg class="w-4 h-4 text-[#7A849E] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle>
                </svg>
                <input id="name"
                       name="name"
                       type="text"
                       value="{{ old('name') }}"
                       placeholder="Your full name"
                       required
                       autofocus
                       autocomplete="name"
                       class="w-full h-11 rounded-xl border border-[#CFD8F2] bg-white pl-10 pr-3.5 text-sm text-[#2E3856] placeholder:text-[#7A849E] transition focus:border-[#4255FF] focus:outline-none focus:ring-4 focus:ring-[#4255FF]/15">
            </div>
        </div>

        <div class="space-y-1">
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
                       autocomplete="username"
                       class="w-full h-11 rounded-xl border border-[#CFD8F2] bg-white pl-10 pr-3.5 text-sm text-[#2E3856] placeholder:text-[#7A849E] transition focus:border-[#4255FF] focus:outline-none focus:ring-4 focus:ring-[#4255FF]/15">
            </div>
        </div>

        <div class="space-y-1">
            <div class="flex items-center justify-between">
                <label for="phone" class="block text-xs font-semibold text-[#2E3856]">Mobile number</label>
                <span class="text-[11px] font-medium text-[#7A849E]">Optional</span>
            </div>
            <div class="relative">
                <svg class="w-4 h-4 text-[#7A849E] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                </svg>
                <input id="phone"
                       name="phone"
                       type="tel"
                       value="{{ old('phone') }}"
                       placeholder="+91 98765 43210"
                       autocomplete="tel"
                       class="w-full h-11 rounded-xl border border-[#CFD8F2] bg-white pl-10 pr-3.5 text-sm text-[#2E3856] placeholder:text-[#7A849E] transition focus:border-[#4255FF] focus:outline-none focus:ring-4 focus:ring-[#4255FF]/15">
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-2">
            <div class="space-y-1">
                <label for="password" class="block text-xs font-semibold text-[#2E3856]">Password</label>
                <div class="relative">
                    <svg class="w-4 h-4 text-[#7A849E] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    <input id="password"
                           name="password"
                           :type="showPw ? 'text' : 'password'"
                           x-model="pw"
                           placeholder="8+ chars"
                           required
                           autocomplete="new-password"
                           class="w-full h-11 rounded-xl border border-[#CFD8F2] bg-white pl-9 pr-9 text-sm text-[#2E3856] placeholder:text-[#7A849E] transition focus:border-[#4255FF] focus:outline-none focus:ring-4 focus:ring-[#4255FF]/15">
                    <button type="button"
                            @click="showPw = !showPw"
                            aria-label="Toggle password visibility"
                            class="absolute right-1.5 top-1/2 -translate-y-1/2 w-7 h-7 rounded-full grid place-items-center text-[#7A849E] hover:text-[#2E3856] hover:bg-[#EDF0F7] transition">
                        <svg x-show="!showPw" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                        <svg x-show="showPw" x-cloak class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                    </button>
                </div>
            </div>

            <div class="space-y-1">
                <label for="password_confirmation" class="block text-xs font-semibold text-[#2E3856]">Confirm password</label>
                <div class="relative">
                    <svg class="w-4 h-4 text-[#7A849E] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                    <input id="password_confirmation"
                           name="password_confirmation"
                           :type="showPw ? 'text' : 'password'"
                           placeholder="Repeat"
                           required
                           autocomplete="new-password"
                           class="w-full h-11 rounded-xl border border-[#CFD8F2] bg-white pl-9 pr-3 text-sm text-[#2E3856] placeholder:text-[#7A849E] transition focus:border-[#4255FF] focus:outline-none focus:ring-4 focus:ring-[#4255FF]/15">
                </div>
            </div>
        </div>

        {{-- Live Password Strength Micro-Bar --}}
        <div x-show="pw.length > 0" x-cloak class="space-y-1">
            <div class="h-1.5 rounded-full bg-[#EDF0F7] overflow-hidden">
                <div class="h-full rounded-full transition-all duration-200"
                     :class="pw.length >= 10 ? 'bg-[#10B981] w-full' : (pw.length >= 8 ? 'bg-[#4255FF] w-2/3' : 'bg-[#D97706] w-1/3')"></div>
            </div>
            <p class="text-[11px] font-medium flex items-center gap-1"
               :class="pw.length >= 10 ? 'text-[#047857]' : (pw.length >= 8 ? 'text-[#4255FF]' : 'text-[#B45309]')">
                <svg x-show="pw.length >= 8" class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                <svg x-show="pw.length < 8" class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <span x-text="pw.length >= 10 ? 'Strong password' : (pw.length >= 8 ? 'Good — add symbols for extra strength' : 'Use at least 8 characters')"></span>
            </p>
        </div>

        <label class="flex items-start gap-2.5 text-xs text-[#586380] cursor-pointer select-none pt-0.5">
            <input type="checkbox"
                   name="terms"
                   value="1"
                   @checked(old('terms'))
                   required
                   class="mt-0.5 w-4 h-4 rounded border-[#CFD8F2] text-[#4255FF] focus:ring-[#4255FF] shrink-0">
            <span class="leading-relaxed">
                I agree to the
                <a href="{{ route('legal', 'terms') }}" class="font-semibold text-[#4255FF] hover:text-[#3444D9] underline">Terms of Service</a>
                and
                <a href="{{ route('legal', 'privacy') }}" class="font-semibold text-[#4255FF] hover:text-[#3444D9] underline">Privacy Policy</a>.
            </span>
        </label>

        <button type="submit"
                class="w-full h-11 rounded-full bg-gradient-to-b from-[#5365FF] to-[#4255FF] hover:brightness-105 text-white text-sm font-bold shadow-md shadow-[#4255FF]/25 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#4255FF] focus-visible:ring-offset-2">
            Create Free Account →
        </button>
    </form>

    <p class="text-xs text-[#586380] text-center">
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold text-[#4255FF] hover:text-[#3444D9] transition">Sign in</a>
    </p>
</div>
@endsection
{{-- END: auth/register.blade.php --}}
