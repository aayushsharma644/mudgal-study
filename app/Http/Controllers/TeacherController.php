<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\SyllabusTopic;
use App\Services\YouTubeFinderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

/* START: TeacherController - Traditional Course Builder & Educator Studio (Modules, Video/PDF Lessons, Publish, Enrollments) */
class TeacherController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->isTeacher(), 403);

        $notebooks = $user->courses()
            ->with(['topics' => fn ($q) => $q->orderBy('order_index')])
            ->withCount(['topics', 'sources', 'enrollments'])
            ->latest('updated_at')
            ->get();

        return view('teacher.dashboard', [
            'notebooks' => $notebooks,
            'switcherCourses' => $notebooks,
            'goalTypes' => Course::GOAL_TYPES,
            'stats' => [
                'total_notebooks' => $notebooks->count(),
                'public_notebooks' => $notebooks->where('visibility', Course::VISIBILITY_PUBLIC)->count(),
                'total_enrollments' => (int) $notebooks->sum('enrollments_count'),
                'total_topics' => (int) $notebooks->sum('topics_count'),
            ],
        ]);
    }

    /* START: storeCourse - Create a structured official teacher course */
    public function storeCourse(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isTeacher(), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:180'],
            'description' => ['nullable', 'string', 'max:1500'],
            'goal_type' => ['required', Rule::in(array_keys(Course::GOAL_TYPES))],
            'level' => ['required', Rule::in(['Beginner', 'Intermediate', 'Advanced'])],
            'price_inr' => ['nullable', 'integer', 'min:0', 'max:99999'],
        ]);

        $course = $user->courses()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'goal_type' => $validated['goal_type'],
            'level' => $validated['level'],
            'price_inr' => (int) ($validated['price_inr'] ?? 0),
            'is_official' => true,
            'visibility' => Course::VISIBILITY_PRIVATE,
        ]);

        return redirect()
            ->route('teacher.dashboard')
            ->with('status', 'Created course "' . $course->title . '". Add Modules & Video Lessons below, then click Publish.');
    }
    /* END: storeCourse */

    /* START: storeLesson - Add a Module/Lesson with optional YouTube/Video URL and PDF notes */
    public function storeLesson(Request $request, Course $course): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isTeacher() && ($course->user_id === $user->id || $user->isAdmin()), 403);

        $validated = $request->validate([
            'unit_name' => ['required', 'string', 'min:2', 'max:160'],
            'topic_title' => ['required', 'string', 'min:2', 'max:180'],
            'video_url' => ['nullable', 'url', 'max:500'],
            'duration_minutes' => ['nullable', 'integer', 'min:1', 'max:600'],
            'priority' => ['nullable', Rule::in(['high', 'medium', 'low'])],
            'notes_pdf' => ['nullable', 'file', 'mimes:pdf,txt,md', 'max:15360'],
        ]);

        $pdfPath = null;
        if ($request->hasFile('notes_pdf')) {
            $pdfPath = $request->file('notes_pdf')->store('teacher-notes/' . $course->id, 'public');
        }

        $nextIndex = ((int) $course->topics()->max('order_index')) + 1;

        $course->topics()->create([
            'unit_name' => $validated['unit_name'],
            'topic_title' => $validated['topic_title'],
            'video_url' => $validated['video_url'] ?? null,
            'notes_pdf_path' => $pdfPath,
            'duration_minutes' => $validated['duration_minutes'] ?? null,
            'priority' => $validated['priority'] ?? SyllabusTopic::PRIORITY_MEDIUM,
            'order_index' => $nextIndex,
            'status' => SyllabusTopic::STATUS_PENDING,
        ]);

        return back()->with('status', 'Added lesson "' . $validated['topic_title'] . '" to ' . $course->title . '.');
    }
    /* END: storeLesson */

    /* START: togglePublish - Toggle Official Course between Draft (Private) and Published (Public) */
    public function togglePublish(Request $request, Course $course): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isTeacher() && ($course->user_id === $user->id || $user->isAdmin()), 403);

        $next = $course->isPublic() ? Course::VISIBILITY_PRIVATE : Course::VISIBILITY_PUBLIC;
        $course->update([
            'visibility' => $next,
            'is_official' => true,
        ]);

        return back()->with('status', $next === Course::VISIBILITY_PUBLIC
            ? 'Published "' . $course->title . '"! Students can now see and enroll on Explore Courses.'
            : 'Moved "' . $course->title . '" back to Draft.');
    }
    /* END: togglePublish */

    /* START: deleteLesson - Remove a lesson from a teacher course */
    public function deleteLesson(Request $request, Course $course, SyllabusTopic $topic): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isTeacher() && ($course->user_id === $user->id || $user->isAdmin()), 403);
        abort_unless($topic->course_id === $course->id, 404);

        if ($topic->notes_pdf_path) {
            Storage::disk('public')->delete($topic->notes_pdf_path);
        }

        $topic->delete();

        return back()->with('status', 'Lesson removed.');
    }
    /* END: deleteLesson */

    /* START: updateCourse - Edit an existing official course's details */
    public function updateCourse(Request $request, Course $course): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isTeacher() && ($course->user_id === $user->id || $user->isAdmin()), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:180'],
            'description' => ['nullable', 'string', 'max:1500'],
            'goal_type' => ['required', Rule::in(array_keys(Course::GOAL_TYPES))],
            'level' => ['required', Rule::in(['Beginner', 'Intermediate', 'Advanced'])],
            'price_inr' => ['nullable', 'integer', 'min:0', 'max:99999'],
        ]);

        $course->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'goal_type' => $validated['goal_type'],
            'level' => $validated['level'],
            'price_inr' => (int) ($validated['price_inr'] ?? 0),
        ]);

        return back()->with('status', 'Updated course "' . $course->title . '".');
    }
    /* END: updateCourse */

    /* START: deleteCourse - Permanently delete a teacher's course */
    public function deleteCourse(Request $request, Course $course): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isTeacher() && ($course->user_id === $user->id || $user->isAdmin()), 403);

        $title = $course->title;
        $course->delete();

        return back()->with('status', 'Deleted course "' . $title . '".');
    }
    /* END: deleteCourse */

    /* START: updateLesson - Edit an existing lesson's title, module, video URL, duration, priority, or PDF */
    public function updateLesson(Request $request, Course $course, SyllabusTopic $topic): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isTeacher() && ($course->user_id === $user->id || $user->isAdmin()), 403);
        abort_unless($topic->course_id === $course->id, 404);

        $validated = $request->validate([
            'unit_name' => ['required', 'string', 'min:2', 'max:160'],
            'topic_title' => ['required', 'string', 'min:2', 'max:180'],
            'video_url' => ['nullable', 'url', 'max:500'],
            'duration_minutes' => ['nullable', 'integer', 'min:1', 'max:600'],
            'priority' => ['nullable', Rule::in(['high', 'medium', 'low'])],
            'notes_pdf' => ['nullable', 'file', 'mimes:pdf,txt,md', 'max:15360'],
        ]);

        $data = [
            'unit_name' => $validated['unit_name'],
            'topic_title' => $validated['topic_title'],
            'video_url' => $validated['video_url'] ?? null,
            'duration_minutes' => $validated['duration_minutes'] ?? null,
            'priority' => $validated['priority'] ?? SyllabusTopic::PRIORITY_MEDIUM,
        ];

        if ($request->hasFile('notes_pdf')) {
            if ($topic->notes_pdf_path) {
                Storage::disk('public')->delete($topic->notes_pdf_path);
            }
            $data['notes_pdf_path'] = $request->file('notes_pdf')->store('teacher-notes/' . $course->id, 'public');
        }

        $topic->update($data);

        return back()->with('status', 'Updated lesson "' . $topic->topic_title . '".');
    }
    /* END: updateLesson */

    /* START: students - Enrolled students roster across the teacher's courses */
    public function students(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->isTeacher(), 403);

        $courseIds = $user->isAdmin()
            ? Course::pluck('id')
            : $user->courses()->pluck('id');

        $enrollments = $courseIds->isNotEmpty()
            ? CourseEnrollment::with([
                'user:id,name,email',
                'course' => fn ($q) => $q->withCount([
                    'topics',
                    'topics as mastered_topics_count' => fn ($tq) => $tq->where('status', SyllabusTopic::STATUS_MASTERED),
                ]),
            ])
                ->whereIn('course_id', $courseIds)
                ->latest('enrolled_at')
                ->paginate(25)
            : collect();

        return view('teacher.students', [
            'enrollments' => $enrollments,
        ]);
    }
    /* END: students */

    /* START: suggestYouTubeVideos - Ranked YouTube Data API v3 lecture suggestions for Teacher Course Builder */
    public function suggestYouTubeVideos(Request $request, YouTubeFinderService $youtube): JsonResponse
    {
        $user = $request->user();
        abort_unless($user->isTeacher(), 403);

        $validated = $request->validate([
            'topic' => ['required', 'string', 'min:2', 'max:180'],
            'course_title' => ['nullable', 'string', 'max:180'],
        ]);

        if (! $youtube->isConfigured()) {
            return response()->json([
                'configured' => false,
                'message' => 'Add YOUTUBE_API_KEY in .env to enable automatic YouTube lecture picking.',
                'videos' => [],
            ], 200);
        }

        try {
            $videos = $youtube->findBestVideos(
                $validated['topic'],
                (string) ($validated['course_title'] ?? ''),
                5
            );

            return response()->json([
                'configured' => true,
                'videos' => $videos,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'configured' => true,
                'message' => $e->getMessage(),
                'videos' => [],
            ], 502);
        }
    }
    /* END: suggestYouTubeVideos */
}
/* END: TeacherController */
