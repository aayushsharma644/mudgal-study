<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Student;
use App\Models\SyllabusTopic;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/* START: RolePortalAuthController - Independent 'teacher' & 'admin' session guards (all 3 portals work simultaneously in 1 browser) */
class RolePortalAuthController extends Controller
{
    /* START: showTeacherLogin - Dedicated Instructor sign-in page */
    public function showTeacherLogin(): View|RedirectResponse
    {
        if (Auth::guard('teacher')->check() && Auth::guard('teacher')->user()?->isTeacher()) {
            return redirect()->route('teacher.dashboard');
        }

        $deskStats = [
            'courses' => Course::where('is_official', true)->count(),
            'lessons' => SyllabusTopic::count(),
            'enrollments' => CourseEnrollment::count(),
        ];

        $sampleCourses = Course::where('is_official', true)
            ->withCount('topics')
            ->latest('updated_at')
            ->limit(2)
            ->get(['id', 'title', 'level', 'visibility']);

        return view('auth.teacher-login', [
            'deskStats' => $deskStats,
            'sampleCourses' => $sampleCourses,
        ]);
    }
    /* END: showTeacherLogin */

    /* START: loginTeacher - Authenticates ONLY into 'teacher' guard without touching Student/Admin tabs */
    public function loginTeacher(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $guard = Auth::guard('teacher');

        if (! $guard->attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Invalid email or password.']);
        }

        $user = $guard->user();
        if (! $user || ! $user->isTeacher()) {
            $guard->logout();

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'This account is not registered as an active Teacher. Students and Admins must use their own portal.']);
        }

        $request->session()->regenerate(false);

        return redirect()->route('teacher.dashboard');
    }
    /* END: loginTeacher */

    /* START: logoutTeacher - Logs out ONLY the 'teacher' guard (keeps Student/Admin tabs signed in) */
    public function logoutTeacher(): RedirectResponse
    {
        Auth::guard('teacher')->logout();

        return redirect()->route('teacher.login');
    }
    /* END: logoutTeacher */

    /* START: showAdminLogin - Dedicated Administrator sign-in page */
    public function showAdminLogin(): View|RedirectResponse
    {
        if (Auth::guard('admin')->check() && Auth::guard('admin')->user()?->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $opsStats = [
            'users' => User::count(),
            'students' => Student::count(),
            'courses' => Course::count(),
        ];

        return view('auth.admin-login', [
            'opsStats' => $opsStats,
        ]);
    }
    /* END: showAdminLogin */

    /* START: loginAdmin - Authenticates ONLY into 'admin' guard without touching Student/Teacher tabs */
    public function loginAdmin(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $guard = Auth::guard('admin');

        if (! $guard->attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Invalid email or password.']);
        }

        $user = $guard->user();
        if (! $user || ! $user->isAdmin()) {
            $guard->logout();

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'This account does not have active Administrator access. Students and Teachers must use their own portal.']);
        }

        $request->session()->regenerate(false);

        return redirect()->route('admin.dashboard');
    }
    /* END: loginAdmin */

    /* START: logoutAdmin - Logs out ONLY the 'admin' guard (keeps Student/Teacher tabs signed in) */
    public function logoutAdmin(): RedirectResponse
    {
        Auth::guard('admin')->logout();

        return redirect()->route('admin.login');
    }
    /* END: logoutAdmin */
}
/* END: RolePortalAuthController */
