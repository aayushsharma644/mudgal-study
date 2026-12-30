{{-- START: auth/teacher-login.blade.php - Dedicated Standalone Split-Screen Instructor Portal Login (Zero Student Header/Footer) --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#4255FF">
    <title>Instructor Sign In — Mudgal-Study Teacher Studio</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/role-portals.css'])
</head>
<body class="rp-body rp-teacher-body">
    <div class="rp-teacher-shell">
        {{-- Left Brand Panel: Creator Studio --}}
        <aside class="rp-teacher-aside">
            <a href="{{ route('home') }}" class="rp-brand-row">
                <img src="{{ asset('images/mudgal-logo-icon.png') }}" alt="Mudgal-Study">
                <div>
                    <p class="font-extrabold text-base leading-tight">Mudgal-Study</p>
                    <p class="text-[11px] opacity-80">Instructor Studio</p>
                </div>
            </a>

            <div>
                <span class="rp-teacher-pill">Dedicated Faculty Portal</span>
                <h1 class="rp-teacher-heading">Build courses students actually finish.</h1>
                <p class="text-sm opacity-85 leading-relaxed max-w-md">
                    Manage modules, auto-pick verified YouTube lectures, attach PDF notes, and track every enrolled learner from one focused studio.
                </p>

                <ul class="rp-teacher-list">
                    <li>
                        <span class="rp-teacher-dot">1</span>
                        <span><strong>Structured Course Builder</strong> — Organize Modules, Video Lessons, PDFs, and Draft/Publish status.</span>
                    </li>
                    <li>
                        <span class="rp-teacher-dot">2</span>
                        <span><strong>YouTube Auto-Pick</strong> — Ranked lecture recommendations from trusted channels in one click.</span>
                    </li>
                    <li>
                        <span class="rp-teacher-dot">3</span>
                        <span><strong>Student Progress Roster</strong> — Track enrollments, completion percentages, and certificates.</span>
                    </li>
                </ul>
            </div>

            <p class="text-xs opacity-70">Isolated Teacher session · Separate from Student &amp; Admin accounts.</p>
        </aside>

        {{-- Right Sign-In Column --}}
        <main class="rp-teacher-main">
            <div class="rp-teacher-card space-y-5">
                <div class="flex items-center gap-2.5 lg:hidden">
                    <img src="{{ asset('images/mudgal-logo-icon.png') }}" alt="Mudgal-Study" class="w-8 h-8 object-contain">
                    <span class="font-extrabold text-sm text-[#2E3856]">Mudgal-Study · Teacher</span>
                </div>

                <div class="space-y-1">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#4255FF]">Instructor Access</p>
                    <h2 class="text-2xl font-extrabold text-[#2E3856]">Sign in to Studio</h2>
                    <p class="text-xs text-[#586380]">Use your verified faculty email and password.</p>
                </div>

                @if ($errors->any())
                    <div class="rp-error">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('teacher.login.submit') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="teacher_email" class="rp-label">Instructor Email</label>
                        <input id="teacher_email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="faculty@mudgal-study.local" class="rp-input">
                    </div>

                    <div>
                        <label for="teacher_password" class="rp-label">Password</label>
                        <input id="teacher_password" type="password" name="password" required placeholder="••••••••" class="rp-input">
                    </div>

                    <label class="inline-flex items-center gap-2 text-xs text-[#586380] cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-[#CBD5E1] text-[#4255FF]">
                        <span>Keep me signed in on this browser</span>
                    </label>

                    <button type="submit" class="rp-btn-teacher">
                        Open Teacher Studio →
                    </button>
                </form>

                <p class="text-[11px] text-center text-[#7A849E] pt-2 border-t border-[#EDF0F7]">
                    This portal is for registered Instructors only.
                </p>
            </div>
        </main>
    </div>
</body>
</html>
{{-- END: auth/teacher-login.blade.php --}}
