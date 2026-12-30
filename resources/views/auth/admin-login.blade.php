{{-- START: auth/admin-login.blade.php - Unified Single-Card Option A Admin Portal (Logo + Live Summary Left, Form Right) --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#4255FF">
    <title>Admin Console Login — Mudgal-Study</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/role-portals.css', 'resources/js/app.js'])
</head>
<body class="rp-body">
    <main class="rp-shell rp-shell--admin">
        {{-- LEFT: Logo + Live Academic Operations Summary --}}
        <aside class="rp-left" aria-label="Mudgal-Study Admin Console overview">
            <a href="{{ route('home') }}" class="rp-brand">
                <img src="{{ asset('images/mudgal-logo-icon.png') }}" alt="Mudgal-Study">
                <div>
                    <div class="rp-brand__name">Mudgal-<span>Study</span></div>
                    <div class="rp-brand__sub">Admin Operations</div>
                </div>
            </a>

            <div>
                <div class="rp-desk-head">
                    <div>
                        <p class="rp-desk-eyebrow">Controller Panel</p>
                        <h2 class="rp-desk-title">Platform Snapshot</h2>
                    </div>
                    <span class="rp-live-pill">
                        <span class="rp-live-dot" aria-hidden="true"></span>
                        <span>Active</span>
                    </span>
                </div>

                <div class="rp-stat-row">
                    <div class="rp-stat-box">
                        <p class="rp-stat-box__val">{{ $opsStats['users'] }}</p>
                        <p class="rp-stat-box__lbl">Accounts</p>
                    </div>
                    <div class="rp-stat-box">
                        <p class="rp-stat-box__val">{{ $opsStats['students'] }}</p>
                        <p class="rp-stat-box__lbl">Students</p>
                    </div>
                    <div class="rp-stat-box">
                        <p class="rp-stat-box__val">{{ $opsStats['courses'] }}</p>
                        <p class="rp-stat-box__lbl">Courses</p>
                    </div>
                </div>

                <div class="rp-course-list">
                    <div class="rp-course-mini">
                        <div>
                            <p class="rp-course-mini__title">Users &amp; Role Management</p>
                            <p class="rp-course-mini__meta">Students, Teachers, and Admins separated by table</p>
                        </div>
                    </div>
                    <div class="rp-course-mini">
                        <div>
                            <p class="rp-course-mini__title">Courses &amp; API Integrations</p>
                            <p class="rp-course-mini__meta">Moderate catalog, Gemini AI, YouTube &amp; OAuth status</p>
                        </div>
                    </div>
                </div>
            </div>

            <p class="rp-desk-note">
                Authorized administrators only — Student and Faculty accounts cannot access this panel.
            </p>
        </aside>

        {{-- RIGHT: Clean Login Form --}}
        <section class="rp-right" x-data="{ showPw: false, showHelp: false }">
            <button type="button" class="rp-help-btn" @click="showHelp = !showHelp" aria-label="Portal help">?</button>

            <div class="rp-mobile-brand">
                <a href="{{ route('home') }}" class="rp-brand">
                    <img src="{{ asset('images/mudgal-logo-icon.png') }}" alt="Mudgal-Study">
                    <div>
                        <div class="rp-brand__name">Mudgal-<span>Study</span></div>
                        <div class="rp-brand__sub">Admin Operations</div>
                    </div>
                </a>
            </div>

            <p class="rp-eyebrow">Academic Administration</p>
            <h1 class="rp-title">Admin Sign In</h1>
            <p class="rp-subtitle">Enter your administrator credentials to manage users, courses, revenue, and AI settings.</p>

            <div x-show="showHelp" x-cloak class="rp-desk-note" style="margin-bottom: 14px;">
                Use an active email listed in the <strong>admins</strong> table. Student and Teacher sessions stay isolated.
            </div>

            @if ($errors->any())
                <div class="rp-error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf
                <div class="rp-field">
                    <label for="admin_email" class="rp-label">Administrator Email</label>
                    <div class="rp-input-wrap">
                        <span class="rp-input-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        </span>
                        <input id="admin_email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@mudgal-study.local" class="rp-input">
                    </div>
                </div>

                <div class="rp-field">
                    <label for="admin_password" class="rp-label">Password</label>
                    <div class="rp-input-wrap">
                        <span class="rp-input-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        </span>
                        <input id="admin_password" :type="showPw ? 'text' : 'password'" name="password" required placeholder="Enter your password" class="rp-input has-toggle">
                        <button type="button" class="rp-pw-toggle" @click="showPw = !showPw" :aria-label="showPw ? 'Hide password' : 'Show password'">
                            <svg x-show="!showPw" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            <svg x-show="showPw" x-cloak width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                        </button>
                    </div>
                </div>

                <div class="rp-row-meta">
                    <label class="rp-check-label">
                        <input type="checkbox" name="remember" class="rounded border-[#CFD8F2] text-[#4255FF]">
                        <span>Keep session active</span>
                    </label>
                </div>

                <button type="submit" class="rp-btn-primary">Enter Admin Console →</button>
            </form>
        </section>
    </main>

    <p class="rp-page-foot">Mudgal-Study Academic Administration · Never share your credentials</p>
</body>
</html>
{{-- END: auth/admin-login.blade.php --}}
