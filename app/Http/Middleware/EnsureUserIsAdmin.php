<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/* START: EnsureUserIsAdmin - Uses isolated 'admin' session guard so Student, Teacher & Admin stay logged in simultaneously */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $guard = Auth::guard('admin');

        if (! $guard->check()) {
            return redirect()->route('admin.login');
        }

        $user = $guard->user();
        if (! $user || ! $user->isAdmin()) {
            $guard->logout();

            return redirect()
                ->route('admin.login')
                ->withErrors(['email' => 'Active Administrator account required.']);
        }

        // Bind 'admin' guard strictly for this request without touching 'web' (Student) or 'teacher' sessions
        Auth::shouldUse('admin');

        return $next($request);
    }
}
/* END: EnsureUserIsAdmin */
