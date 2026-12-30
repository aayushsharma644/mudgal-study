<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/* START: EnsureUserIsTeacher - Uses isolated 'teacher' session guard so Student, Teacher & Admin stay logged in simultaneously */
class EnsureUserIsTeacher
{
    public function handle(Request $request, Closure $next): Response
    {
        $guard = Auth::guard('teacher');

        if (! $guard->check()) {
            return redirect()->route('teacher.login');
        }

        $user = $guard->user();
        if (! $user || ! $user->isTeacher()) {
            $guard->logout();

            return redirect()
                ->route('teacher.login')
                ->withErrors(['email' => 'Active Teacher account required.']);
        }

        // Bind 'teacher' guard strictly for this request without touching 'web' (Student) or 'admin' sessions
        Auth::shouldUse('teacher');

        return $next($request);
    }
}
/* END: EnsureUserIsTeacher */
