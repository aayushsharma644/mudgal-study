{{-- START: partials/site-footer.blade.php - Option A 4-column footer with real anchors and India-focused tagline --}}
<footer class="sh-footer">
    <div class="sh-container space-y-8">
        <div class="sh-footer__grid">
            <div class="space-y-3 sh-footer__brand-col">
                <a href="{{ route('home') }}" class="sh-brand">
                    <img src="{{ asset('images/mudgal-logo-icon.png') }}" alt="Mudgal-Study" class="w-8 h-8 object-contain shrink-0">
                    <span class="font-extrabold text-base text-[#2E3856] whitespace-nowrap">Mudgal-<span class="text-[#4255FF]">Study</span></span>
                </a>
                <p class="text-xs text-[#586380] max-w-xs leading-relaxed">
                    Your personal AI professor for competitive exams, university semesters, and modern tech skills—built for focused study on any device.
                </p>
            </div>

            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#4255FF] mb-3">Platform</p>
                <a href="{{ route('courses.explore') }}" class="sh-footer__link">Explore Notebooks</a>
                <a href="{{ route('home') }}#live-sandbox" class="sh-footer__link">Live Lesson Demo</a>
                <a href="{{ route('home') }}#notebook-studio" class="sh-footer__link">Notebook Studio</a>
                <a href="{{ route('pricing') }}" class="sh-footer__link">Pricing</a>
            </div>

            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#4255FF] mb-3">Account</p>
                <a href="{{ route('register') }}" class="sh-footer__link">Start Free</a>
                <a href="{{ route('login') }}" class="sh-footer__link">Sign In</a>
                <a href="{{ route('dashboard') }}" class="sh-footer__link">Student Dashboard</a>
            </div>

            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#4255FF] mb-3">Legal</p>
                <a href="{{ route('legal', 'privacy') }}" class="sh-footer__link">Privacy Policy</a>
                <a href="{{ route('legal', 'terms') }}" class="sh-footer__link">Terms of Service</a>
                <a href="{{ route('legal', 'refund') }}" class="sh-footer__link">Refund Policy</a>
            </div>
        </div>

        <div class="pt-5 border-t border-[#E2E7F0] text-xs text-[#7A849E] flex flex-wrap items-center justify-between gap-2">
            <p>© {{ date('Y') }} Mudgal-Study. All rights reserved.</p>
            <p>Made for focused exam prep in India.</p>
        </div>
    </div>
</footer>
{{-- END: partials/site-footer.blade.php --}}
