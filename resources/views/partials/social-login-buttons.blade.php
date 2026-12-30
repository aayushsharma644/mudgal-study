{{-- START: partials/social-login-buttons.blade.php - Option A Compact 2-Column OAuth Pills (Tailwind v4) --}}
<div class="grid grid-cols-2 gap-2.5">
    <a href="{{ route('social.redirect', 'google') }}"
       class="h-11 rounded-full bg-white border border-[#CFD8F2] hover:border-[#4255FF] hover:bg-[#EEF0FF]/60 text-[#2E3856] text-sm font-semibold inline-flex items-center justify-center gap-2 shadow-sm transition">
        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#4285F4" d="M23.52 12.27c0-.85-.08-1.68-.22-2.48H12v4.69h6.46a5.52 5.52 0 0 1-2.4 3.62v3.01h3.88c2.27-2.09 3.58-5.17 3.58-8.84z"/>
            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.94-2.91l-3.88-3.01c-1.07.72-2.45 1.15-4.06 1.15-3.12 0-5.77-2.11-6.72-4.96H1.27v3.11A12 12 0 0 0 12 24z"/>
            <path fill="#FBBC05" d="M5.28 14.27a7.21 7.21 0 0 1 0-4.54V6.62H1.27a12 12 0 0 0 0 10.76l4.01-3.11z"/>
            <path fill="#EA4335" d="M12 4.77c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.27 6.62l4.01 3.11c.95-2.85 3.6-4.96 6.72-4.96z"/>
        </svg>
        <span>Google</span>
    </a>

    <a href="{{ route('social.redirect', 'github') }}"
       class="h-11 rounded-full bg-white border border-[#CFD8F2] hover:border-[#4255FF] hover:bg-[#EEF0FF]/60 text-[#2E3856] text-sm font-semibold inline-flex items-center justify-center gap-2 shadow-sm transition">
        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M12 .5C5.65.5.5 5.65.5 12a11.5 11.5 0 0 0 7.86 10.92c.58.1.79-.25.79-.56v-2.17c-3.2.7-3.87-1.36-3.87-1.36-.52-1.33-1.28-1.69-1.28-1.69-1.05-.72.08-.7.08-.7 1.16.08 1.77 1.19 1.77 1.19 1.03 1.77 2.7 1.26 3.36.96.1-.75.4-1.26.73-1.55-2.55-.29-5.24-1.28-5.24-5.68 0-1.25.45-2.28 1.19-3.08-.12-.29-.52-1.46.11-3.05 0 0 .97-.31 3.17 1.18a10.9 10.9 0 0 1 5.77 0c2.2-1.49 3.17-1.18 3.17-1.18.63 1.59.23 2.76.11 3.05.74.8 1.19 1.83 1.19 3.08 0 4.41-2.69 5.39-5.25 5.67.41.36.78 1.06.78 2.14v3.17c0 .31.21.67.8.56A11.5 11.5 0 0 0 23.5 12C23.5 5.65 18.35.5 12 .5z"/>
        </svg>
        <span>GitHub</span>
    </a>
</div>

<div class="relative flex items-center my-1">
    <span class="flex-1 h-px bg-[#DCE3F5]"></span>
    <span class="px-3 text-[11px] font-semibold uppercase tracking-wider text-[#7A849E]">or continue with email</span>
    <span class="flex-1 h-px bg-[#DCE3F5]"></span>
</div>
{{-- END: partials/social-login-buttons.blade.php --}}
