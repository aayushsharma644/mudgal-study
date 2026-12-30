<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\PracticeAttempt;
use App\Models\SyllabusTopic;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

/* START: AdminDashboardController - Provides platform KPIs, user plan/role toggles, and global AI model settings */
class AdminDashboardController extends Controller
{
    /* START: index - Show platform-wide KPIs: users, courses, revenue, and AI API usage estimate */
    public function index(): View
    {
        $totalUsers = User::count();
        $proUsers = User::where('plan_type', 'pro')->count();
        $totalCourses = Course::count();
        $totalTopicsGenerated = SyllabusTopic::whereNotNull('lesson_content')->count();
        $totalQuizAttempts = PracticeAttempt::count();
        $paidTransactions = Transaction::where('status', Transaction::STATUS_PAID);
        $totalRevenueInr = (float) (clone $paidTransactions)->where('currency', 'INR')->sum('amount');
        $totalRevenueUsd = (float) (clone $paidTransactions)->where('currency', 'USD')->sum('amount');

        $recentTransactions = Transaction::with('user:id,name,email')
            ->latest()
            ->limit(8)
            ->get();

        return view('admin.dashboard', [
            'kpis' => [
                'users' => $totalUsers,
                'pro_users' => $proUsers,
                'courses' => $totalCourses,
                'lessons_cached' => $totalTopicsGenerated,
                'quiz_attempts' => $totalQuizAttempts,
                'api_calls_est' => $totalCourses + $totalTopicsGenerated + ($totalQuizAttempts * 2),
                'revenue_inr' => $totalRevenueInr,
                'revenue_usd' => $totalRevenueUsd,
            ],
            'recentTransactions' => $recentTransactions,
        ]);
    }
    /* END: index */

    /* START: users - Paginated user directory with plan and admin role toggles */
    public function users(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $users = User::query()
            ->with(['admin', 'teacher'])
            ->withCount('courses')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.users', [
            'users' => $users,
            'search' => $search,
        ]);
    }
    /* END: users */

    /* START: togglePro - Toggle a user's plan between free and pro */
    public function togglePro(User $user): RedirectResponse
    {
        if ($user->plan_type === 'pro') {
            $user->update([
                'plan_type' => 'free',
                'plan_expires_at' => null,
            ]);
            $message = "{$user->name} downgraded to Free.";
        } else {
            $user->update([
                'plan_type' => 'pro',
                'plan_expires_at' => now()->addDays(30),
            ]);
            $message = "{$user->name} upgraded to Pro for 30 days.";
        }

        return back()->with('status', $message);
    }
    /* END: togglePro */

    /* START: toggleAdmin - Manage administrator access strictly in dedicated admins table */
    public function toggleAdmin(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['admin' => 'You cannot revoke your own administrator access.']);
        }

        if ($user->isAdmin()) {
            $user->admin()->update(['is_active' => false]);
            $message = "{$user->name} admin access revoked.";
        } else {
            $user->admin()->updateOrCreate([], [
                'role_level' => 'super_admin',
                'department' => 'Operations',
                'is_active' => true,
            ]);
            $message = "{$user->name} granted admin access.";
        }

        return back()->with('status', $message);
    }
    /* END: toggleAdmin */

    /* START: toggleTeacher - Manage educator access strictly in dedicated teachers table */
    public function toggleTeacher(User $user): RedirectResponse
    {
        if ($user->hasTeacherRole()) {
            $user->teacher()->update(['status' => 'suspended']);
            $label = 'removed from Teacher Studio';
        } else {
            $user->teacher()->updateOrCreate([], [
                'is_verified' => true,
                'status' => 'active',
            ]);
            $label = 'granted Teacher Studio access';
        }

        return back()->with('status', "{$user->name} {$label}.");
    }
    /* END: toggleTeacher */

    /* START: aiSettings - Display global Gemini model, rate limits, and integration key status */
    public function aiSettings(): View
    {
        $settings = [
            'model' => Cache::get('ai_prof.model', config('services.gemini.model', 'gemini-3.8-flash')),
            'timeout' => (int) Cache::get('ai_prof.timeout', config('services.gemini.timeout', 90)),
            'daily_free_limit' => (int) Cache::get('ai_prof.daily_free_limit', 15),
            'key_configured' => ! empty(config('services.gemini.api_key')),
            'youtube_configured' => ! empty(config('services.youtube.api_key')),
            'google_oauth_configured' => ! empty(config('services.google.client_id')) && ! empty(config('services.google.client_secret')),
        ];

        return view('admin.ai-settings', [
            'settings' => $settings,
        ]);
    }
    /* END: aiSettings */

    /* START: courses - Platform-wide course & notebook moderation directory */
    public function courses(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $filter = trim((string) $request->query('filter', 'all'));

        $courses = Course::with('user:id,name,email')
            ->withCount(['topics', 'sources', 'enrollments'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->when($filter === 'official', fn ($q) => $q->where('is_official', true))
            ->when($filter === 'public', fn ($q) => $q->where('visibility', Course::VISIBILITY_PUBLIC))
            ->when($filter === 'private', fn ($q) => $q->where('visibility', Course::VISIBILITY_PRIVATE))
            ->latest('updated_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.courses', [
            'courses' => $courses,
            'search' => $search,
            'filter' => $filter,
        ]);
    }
    /* END: courses */

    /* START: toggleCourseVisibility - Publish or unpublish any course on the platform */
    public function toggleCourseVisibility(Course $course): RedirectResponse
    {
        $next = $course->isPublic() ? Course::VISIBILITY_PRIVATE : Course::VISIBILITY_PUBLIC;
        $course->update(['visibility' => $next]);

        return back()->with('status', "\"{$course->title}\" is now {$next}.");
    }
    /* END: toggleCourseVisibility */

    /* START: deleteCourse - Remove a course/notebook from the platform */
    public function deleteCourse(Course $course): RedirectResponse
    {
        $title = $course->title;
        $course->delete();

        return back()->with('status', "Deleted course \"{$title}\".");
    }
    /* END: deleteCourse */

    /* START: updateAiSettings - Persist global AI professor tuning options in cache */
    public function updateAiSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'model' => ['required', 'string', 'max:80'],
            'timeout' => ['required', 'integer', 'min:15', 'max:180'],
            'daily_free_limit' => ['required', 'integer', 'min:1', 'max:500'],
        ]);

        Cache::forever('ai_prof.model', trim($validated['model']));
        Cache::forever('ai_prof.timeout', (int) $validated['timeout']);
        Cache::forever('ai_prof.daily_free_limit', (int) $validated['daily_free_limit']);

        return back()->with('status', 'Global AI settings saved.');
    }
    /* END: updateAiSettings */
}
/* END: AdminDashboardController */
