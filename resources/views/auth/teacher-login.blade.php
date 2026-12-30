{{-- START: auth/teacher-login.blade.php - Unified Single-Card Option A Faculty Portal (Logo + Live Snapshot Left, Form Right) --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#4255FF">
    <title>Faculty Room Login — Mudgal-Study</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/role-portals.css', 'resources/js/app.js'])
</head>
<body class="rp-body">
    <main class="rp-shell">
        {{-- LEFT: Logo + Real Live Teaching Snapshot --}}
        <aside class="rp-left" aria-label="Mudgal-Study Faculty Room overview">
            <a href="{{ route('home') }}" class="rp-brand">
                <img src="{{ asset('images/mudgal-logo-icon.png') }}" alt="Mudgal-Study">
                <div>
                    <div class="rp-brand__name">Mudgal-<span>Study</span></div>
                    <div class="rp-brand__sub">Faculty Room</div>
                </div>
            </a>

            <div>
                <div class="rp-desk-head">
                    <div>
                        <p class="rp-desk-eyebrow">Live Desk</p>
                        <h2 class="rp-desk-title">Active Teaching Snapshot</h2>
                    </div>
                    <span class="rp-live-pill">
                        <span class="rp-live-dot" aria-hidden="true"></span>
                        <span>Session Open</span>
                    </span>
                </div>

                <div class="rp-stat-row">
                    <div class="rp-stat-box">
                        <p class="rp-stat-box__val">{{ $deskStats['courses'] }}</p>
                        <p class="rp-stat-box__lbl">Official Courses</p>
                    </div>
                    <div class="rp-stat-box">
                        <p class="rp-stat-box__val">{{ $deskStats['lessons'] }}</p>
                        <p class="rp-stat-box__lbl">Total Lessons</p>
                    </div>
                    <div class="rp-stat-box">
                        <p class="rp-stat-box__val">{{ $deskStats['enrollments'] }}</p>
                        <p class="rp-stat-box__lbl">Enrollments</p>
                    </div>
                </div>

                <div class="rp-course-list">
                    @forelse ($sampleCourses as $sc)
                        <div class="rp-course-mini">
                            <div style="min-width:0;">
                                <p class="rp-course-mini__title">{{ $sc->title }}</p>
                                <p class="rp-course-mini__meta">{{ $sc->level ?? 'Beginner' }} · {{ (int) $sc->topics_count }} structured lessons</p>
                            </div>
                            <span class="rp-course-badge">{{ $sc->visibility === 'public' ? 'Live' : 'Draft' }}</span>
                        </div>
                    @empty
                        <div class="rp-course-mini">
                            <div>
                                <p class="rp-course-mini__title">Ready for your first official batch</p>
                                <p class="rp-course-mini__meta">Create modules, pick YouTube lectures &amp; upload PDF notes.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

            <p class="rp-desk-note">
                Teaching made structured — Videos, PDF Notes, Practice Quizzes, and Student Progress inside your isolated Faculty Room.
            </p>
        </aside>

        {{-- RIGHT: Clean Login Form --}}
        <section class="rp-right" x-data="{ showPw: false }">
            <div class="rp-mobile-brand">
                <a href="{{ route('home') }}" class="rp-brand">
                    <img src="{{ asset('images/mudgal-logo-icon.png') }}" alt="Mudgal-Study">
                    <div>
                        <div class="rp-brand__name">Mudgal-<span>Study</span></div>
                        <div class="rp-brand__sub">Faculty Room</div>
                    </div>
                </a>
            </div>

            <p class="rp-eyebrow">Educator Sign In</p>
            <h1 class="rp-title">Welcome back, Professor</h1>
            <p class="rp-subtitle">Enter your faculty credentials to manage batches, lectures, notes, and students.</p>

            @if ($errors->any())
                <div class="rp-error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('teacher.login.submit') }}">
                @csrf
                <div class="rp-field">
                    <label for="teacher_email" class="rp-label">Faculty Email</label>
                    <div class="rp-input-wrap">
                        <span class="rp-input-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        </span>
                        <input id="teacher_email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="faculty@mudgal-study.local" class="rp-input">
                    </div>
                </div>

                <div class="rp-field">
                    <label for="teacher_password" class="rp-label">Password</label>
                    <div class="rp-input-wrap">
                        <span class="rp-input-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        </span>
                        <input id="teacher_password" :type="showPw ? 'text' : 'password'" name="password" required placeholder="Enter your password" class="rp-input has-toggle">
                        <button type="button" class="rp-pw-toggle" @click="showPw = !showPw" :aria-label="showPw ? 'Hide password' : 'Show password'">
                            <svg x-show="!showPw" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            <svg x-show="showPw" x-cloak width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                        </button>
                    </div>
                </div>

                <div class="rp-row-meta">
                    <label class="rp-check-label">
                        <input type="checkbox" name="remember" class="rounded border-[#CFD8F2] text-[#4255FF]">
                        <span>Keep me signed in</span>
                    </label>
                </div>

                <button type="submit" class="rp-btn-primary">Enter Faculty Room →</button>
            </form>
        </section>
    </main>

    <p class="rp-page-foot">Mudgal-Study Faculty Room · Isolated Instructor Portal</p>
</body>
</html>
{{-- END: auth/teacher-login.blade.php --}}
