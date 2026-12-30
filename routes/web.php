<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Auth\RolePortalAuthController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\CourseContextController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\CourseEnrollmentController;
use App\Http\Controllers\CourseSourceController;
use App\Http\Controllers\MentorController;
use App\Http\Controllers\NotebookStudioController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\StudyWorkspaceController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

/* START: Public Pages Module */
Route::get('/', [PublicPageController::class, 'landing'])->name('home');
Route::get('/exams/{slug}', [PublicPageController::class, 'examCategory'])->name('exams.show');
Route::get('/tracks/{slug}', [PublicPageController::class, 'track'])->name('tracks.show');
Route::get('/explore', [CourseController::class, 'explore'])->name('courses.explore');
Route::get('/pricing', [PublicPageController::class, 'pricing'])->name('pricing');
Route::get('/legal/{page}', [PublicPageController::class, 'legal'])->name('legal');
Route::get('/courses/{course}', [CourseEnrollmentController::class, 'show'])
    ->whereNumber('course')
    ->name('courses.show');
/* END: Public Pages Module */

/* START: Social Login OAuth Routes (Google & GitHub) */
Route::middleware('guest')->group(function () {
    Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])->name('social.redirect');
    Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])->name('social.callback');
});
/* END: Social Login OAuth Routes */

/* START: Authenticated Student, Profile & Billing Modules */
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    /* START: Onboarding & Learning Profile */
    Route::get('/onboarding', [OnboardingController::class, 'show'])->name('onboarding.show');
    Route::post('/onboarding', [OnboardingController::class, 'store'])->name('onboarding.store');
    Route::get('/profile', [OnboardingController::class, 'show'])->name('profile.edit');
    Route::patch('/profile/learning-preferences', [OnboardingController::class, 'updatePreferences'])
        ->name('profile.preferences.update');
    /* END: Onboarding & Learning Profile */

    /* START: Course & Exam Context Setup Routes */
    Route::get('/contexts', [CourseContextController::class, 'index'])->name('contexts.index');
    Route::post('/contexts', [CourseContextController::class, 'store'])->name('contexts.store');
    Route::patch('/contexts/{context}/activate', [CourseContextController::class, 'activate'])->name('contexts.activate');
    Route::delete('/contexts/{context}', [CourseContextController::class, 'destroy'])->name('contexts.destroy');
    /* END: Course & Exam Context Setup Routes */

    /* START: Courses & Student Study Workspace */
    Route::get('/dashboard', [CourseController::class, 'index'])->name('dashboard');
    Route::get('/mentor', [MentorController::class, 'index'])->name('mentor.index');
    Route::patch('/mentor/daily-goal', [MentorController::class, 'updateGoal'])->name('mentor.goal.update');
    Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    Route::patch('/courses/{course}/visibility', [CourseController::class, 'toggleVisibility'])->name('courses.visibility');
    Route::get('/my-courses', [CourseEnrollmentController::class, 'index'])->name('my-courses.index');
    Route::post('/courses/{course}/enroll', [CourseEnrollmentController::class, 'store'])->name('courses.enroll');
    Route::get('/courses/{course}/learn', [CourseEnrollmentController::class, 'learn'])->name('courses.learn');
    Route::get('/courses/{course}/certificate', [CourseEnrollmentController::class, 'certificate'])->name('courses.certificate');
    Route::post('/courses/{course}/fork', [CourseController::class, 'fork'])->name('courses.fork');
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');

    /* START: NotebookLM-style Multi-Source & Full Studio Routes */
    Route::get('/courses/{course}/sources', [CourseSourceController::class, 'index'])->name('sources.index');
    Route::post('/courses/{course}/sources', [CourseSourceController::class, 'store'])->name('sources.store');
    Route::patch('/courses/{course}/sources/{source}/toggle', [CourseSourceController::class, 'toggle'])->name('sources.toggle');
    Route::delete('/courses/{course}/sources/{source}', [CourseSourceController::class, 'destroy'])->name('sources.destroy');
    Route::post('/courses/{course}/studio-notes', [NotebookStudioController::class, 'saveNote'])->name('notebook.notes.store');
    Route::patch('/courses/{course}/artifacts/{artifact}/read', [NotebookStudioController::class, 'markArtifactRead'])->name('notebook.artifacts.read');
    Route::delete('/courses/{course}/artifacts/{artifact}', [NotebookStudioController::class, 'deleteArtifact'])->name('notebook.artifacts.destroy');
    Route::patch('/courses/{course}/chat/{message}/feedback', [NotebookStudioController::class, 'feedbackMessage'])->name('notebook.chat.feedback');
    Route::delete('/courses/{course}/chat', [NotebookStudioController::class, 'clearChat'])->name('notebook.chat.clear');
    Route::middleware('throttle:20,1')->group(function () {
        Route::post('/courses/{course}/chat', [NotebookStudioController::class, 'chat'])->name('notebook.chat');
        Route::post('/courses/{course}/studio/{tool}', [NotebookStudioController::class, 'generateStudioTool'])->name('notebook.studio');
    });
    /* END: NotebookLM-style Multi-Source & Full Studio Routes */

    Route::get('/study/{course}', [StudyWorkspaceController::class, 'show'])->name('study.show');
    Route::get('/courses/{course}/workspace', [StudyWorkspaceController::class, 'show'])->name('workspace.show');
    Route::get('/courses/{course}/topics/{topic}', [StudyWorkspaceController::class, 'loadTopic'])
        ->name('workspace.topic.load');
    Route::patch('/courses/{course}/topics/{topic}/status', [StudyWorkspaceController::class, 'updateStatus'])
        ->name('workspace.topic.status');
    Route::post('/courses/{course}/topics/{topic}/quiz/submit', [StudyWorkspaceController::class, 'submitQuiz'])
        ->name('workspace.quiz.submit');

    /* START: Rate-Limited Gemini AI Endpoints (prevents quota abuse) */
    Route::middleware('throttle:20,1')->group(function () {
        Route::post('/courses/{course}/topics/{topic}/regenerate', [StudyWorkspaceController::class, 'regenerateTopic'])
            ->name('workspace.topic.regenerate');
        Route::post('/courses/{course}/topics/{topic}/quiz', [StudyWorkspaceController::class, 'generateQuiz'])
            ->name('workspace.quiz.generate');
        Route::post('/courses/{course}/topics/{topic}/doubt', [StudyWorkspaceController::class, 'askDoubt'])
            ->name('workspace.topic.doubt');
        Route::post('/courses/{course}/topics/{topic}/flashcards', [StudyWorkspaceController::class, 'generateFlashcards'])
            ->name('workspace.topic.flashcards');
        Route::post('/courses/{course}/study-plan', [StudyWorkspaceController::class, 'buildStudyPlan'])
            ->name('workspace.study-plan');
        Route::post('/courses/{course}/topics/{topic}/viva', [StudyWorkspaceController::class, 'runViva'])
            ->name('workspace.topic.viva');
    });
    /* END: Rate-Limited Gemini AI Endpoints */
    /* END: Courses & Student Study Workspace */

    /* START: Billing & Subscriptions Module */
    Route::get('/billing/checkout/{plan}', [BillingController::class, 'checkout'])->name('billing.checkout');
    Route::post('/billing/verify', [BillingController::class, 'verify'])->name('billing.verify');
    Route::get('/billing/history', [BillingController::class, 'history'])->name('billing.history');
    /* END: Billing & Subscriptions Module */
});
/* END: Authenticated Student, Profile & Billing Modules */

/* START: Separate Role Login Portals (1 Account = 1 Role Strictly) */
Route::get('/teacher/login', [RolePortalAuthController::class, 'showTeacherLogin'])->name('teacher.login');
Route::post('/teacher/login', [RolePortalAuthController::class, 'loginTeacher'])->name('teacher.login.submit');
Route::post('/teacher/logout', [RolePortalAuthController::class, 'logoutTeacher'])->name('teacher.logout');

Route::get('/admin/login', [RolePortalAuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [RolePortalAuthController::class, 'loginAdmin'])->name('admin.login.submit');
Route::post('/admin/logout', [RolePortalAuthController::class, 'logoutAdmin'])->name('admin.logout');
/* END: Separate Role Login Portals */

/* START: Teacher / Educator Studio (Strictly protected by 'teacher' middleware -> redirects guests to /teacher/login) */
Route::middleware([
    'teacher',
])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/', [TeacherController::class, 'index'])->name('dashboard');
    Route::get('/students', [TeacherController::class, 'students'])->name('students');
    Route::post('/courses', [TeacherController::class, 'storeCourse'])->name('courses.store');
    Route::patch('/courses/{course}', [TeacherController::class, 'updateCourse'])->name('courses.update');
    Route::delete('/courses/{course}', [TeacherController::class, 'deleteCourse'])->name('courses.destroy');
    Route::post('/courses/{course}/lessons', [TeacherController::class, 'storeLesson'])->name('lessons.store');
    Route::patch('/courses/{course}/lessons/{topic}', [TeacherController::class, 'updateLesson'])->name('lessons.update');
    Route::patch('/courses/{course}/publish', [TeacherController::class, 'togglePublish'])->name('courses.publish');
    Route::delete('/courses/{course}/lessons/{topic}', [TeacherController::class, 'deleteLesson'])->name('lessons.destroy');
    Route::post('/youtube/suggest', [TeacherController::class, 'suggestYouTubeVideos'])->name('youtube.suggest');
});
/* END: Teacher / Educator Studio */

/* START: Admin Console Module (Strictly protected by 'admin' middleware -> redirects guests to /admin/login) */
Route::middleware([
    'admin',
])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/users', [AdminDashboardController::class, 'users'])->name('users');
    Route::patch('/users/{user}/toggle-pro', [AdminDashboardController::class, 'togglePro'])->name('users.toggle-pro');
    Route::patch('/users/{user}/toggle-admin', [AdminDashboardController::class, 'toggleAdmin'])->name('users.toggle-admin');
    Route::patch('/users/{user}/toggle-teacher', [AdminDashboardController::class, 'toggleTeacher'])->name('users.toggle-teacher');
    Route::get('/courses', [AdminDashboardController::class, 'courses'])->name('courses');
    Route::patch('/courses/{course}/toggle-visibility', [AdminDashboardController::class, 'toggleCourseVisibility'])->name('courses.toggle-visibility');
    Route::delete('/courses/{course}', [AdminDashboardController::class, 'deleteCourse'])->name('courses.destroy');
    Route::get('/ai-settings', [AdminDashboardController::class, 'aiSettings'])->name('ai-settings');
    Route::post('/ai-settings', [AdminDashboardController::class, 'updateAiSettings'])->name('ai-settings.update');
});
/* END: Admin Console Module */
