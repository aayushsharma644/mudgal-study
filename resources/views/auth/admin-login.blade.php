{{-- START: auth/admin-login.blade.php - Dedicated Standalone Minimal Dark Operations Login (Zero Student Header/Footer) --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#16181D">
    <title>Admin Sign In — Mudgal-Study Operations</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/role-portals.css'])
</head>
<body class="rp-body rp-admin-body">
    <main class="rp-admin-card space-y-5">
        <div class="text-center space-y-2">
            <div class="rp-admin-shield" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    <path d="M9 12l2 2 4-4"></path>
                </svg>
            </div>
            <span class="rp-admin-badge">Restricted Operations</span>
            <h1 class="text-2xl font-extrabold text-[#F1F3F6]">Admin Console</h1>
            <p class="text-xs text-[#9CA3AF]">Mudgal-Study platform administration</p>
        </div>

        @if ($errors->any())
            <div class="rp-admin-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
            @csrf
            <div>
                <label for="admin_email" class="rp-admin-label">Administrator Email</label>
                <input id="admin_email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@mudgal-study.local" class="rp-admin-input">
            </div>

            <div>
                <label for="admin_password" class="rp-admin-label">Password</label>
                <input id="admin_password" type="password" name="password" required placeholder="••••••••" class="rp-admin-input">
            </div>

            <label class="inline-flex items-center gap-2 text-xs text-[#9CA3AF] cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-[#4B5563] bg-[#16181D] text-[#10B981]">
                <span>Keep session active</span>
            </label>

            <button type="submit" class="rp-btn-admin">
                Verify &amp; Enter Console →
            </button>
        </form>

        <p class="text-[11px] text-center text-[#6B7280] pt-2 border-t border-[#2E333D]">
            Authorized administrators only · Isolated session guard.
        </p>
    </main>
</body>
</html>
{{-- END: auth/admin-login.blade.php --}}
