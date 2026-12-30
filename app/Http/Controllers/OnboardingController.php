<?php

namespace App\Http\Controllers;

use App\Models\CourseContext;
use App\Models\UserLearningProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/* START: OnboardingController - Manages initial learner profiling and header quick-toggle preference updates */
class OnboardingController extends Controller
{
    /* START: show - Display the onboarding setup form pre-populated with any existing preferences */
    public function show(Request $request): View
    {
        $user = $request->user();
        $profile = $user->learningProfile;
        $existingCourses = $user->courses()
            ->latest()
            ->limit(4)
            ->get(['id', 'title', 'goal_type', 'updated_at']);

        return view('onboarding.setup', [
            'profile' => $profile,
            'existingCourses' => $existingCourses,
            'languages' => UserLearningProfile::SUPPORTED_LANGUAGES,
            'styles' => UserLearningProfile::LEARNING_STYLES,
            'levels' => UserLearningProfile::LEVELS,
        ]);
    }
    /* END: show */

    /* START: store - Validate and persist the learner's personalized AI Professor profile */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'preferred_language' => ['required', 'string', Rule::in(UserLearningProfile::SUPPORTED_LANGUAGES)],
            'learning_style' => ['required', 'string', Rule::in(array_keys(UserLearningProfile::LEARNING_STYLES))],
            'current_level' => ['required', 'string', Rule::in(array_keys(UserLearningProfile::LEVELS))],
            'daily_study_minutes' => ['required', 'integer', 'min:10', 'max:480'],
            'custom_gemini_key' => ['nullable', 'string', 'max:255'],
            'exam_name' => ['nullable', 'string', 'max:160'],
            'subject_name' => ['nullable', 'string', 'max:160'],
            'syllabus_text' => ['nullable', 'string'],
            'pyq_text' => ['nullable', 'string'],
        ]);

        $user = $request->user();
        $existing = $user->learningProfile;

        $payload = [
            'preferred_language' => $validated['preferred_language'],
            'learning_style' => $validated['learning_style'],
            'current_level' => $validated['current_level'],
            'daily_study_minutes' => $validated['daily_study_minutes'],
        ];

        // Preserve existing encrypted API key when the field is left blank
        if (! empty(trim((string) ($validated['custom_gemini_key'] ?? '')))) {
            $payload['custom_gemini_key'] = trim($validated['custom_gemini_key']);
        } elseif (! $existing) {
            $payload['custom_gemini_key'] = null;
        }

        $user->learningProfile()->updateOrCreate(
            ['user_id' => $user->id],
            $payload
        );

        /* START: Auto-save active CourseContext from onboarding goal selection */
        $examName = trim((string) ($validated['exam_name'] ?? ''));
        $subjectName = trim((string) ($validated['subject_name'] ?? ''));
        if ($examName !== '' && $subjectName !== '') {
            CourseContext::where('user_id', $user->id)->update(['is_active' => false]);
            CourseContext::create([
                'user_id' => $user->id,
                'exam_name' => $examName,
                'subject_name' => $subjectName,
                'syllabus_text' => trim((string) ($validated['syllabus_text'] ?? '')) ?: null,
                'pyq_text' => trim((string) ($validated['pyq_text'] ?? '')) ?: null,
                'is_active' => true,
            ]);
        }
        /* END: Auto-save active CourseContext from onboarding goal selection */

        return redirect()
            ->route('dashboard')
            ->with('status', 'Your personalized AI Professor profile is ready.');
    }
    /* END: store */

    /* START: updatePreferences - Lightweight PATCH endpoint for the workspace top-bar Language/Style quick-toggle */
    public function updatePreferences(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'preferred_language' => ['sometimes', 'string', Rule::in(UserLearningProfile::SUPPORTED_LANGUAGES)],
            'learning_style' => ['sometimes', 'string', Rule::in(array_keys(UserLearningProfile::LEARNING_STYLES))],
            'current_level' => ['sometimes', 'string', Rule::in(array_keys(UserLearningProfile::LEVELS))],
            'daily_study_minutes' => ['sometimes', 'integer', 'min:10', 'max:480'],
            'custom_gemini_key' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();
        $profile = $user->learningProfile()->firstOrCreate(
            ['user_id' => $user->id],
            [
                'preferred_language' => 'English',
                'learning_style' => 'visual_diagrams',
                'current_level' => 'beginner',
                'daily_study_minutes' => 45,
            ]
        );

        if (array_key_exists('custom_gemini_key', $validated) && empty(trim((string) $validated['custom_gemini_key']))) {
            unset($validated['custom_gemini_key']);
        }

        $profile->fill($validated)->save();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Learning preferences updated.',
                'profile' => [
                    'preferred_language' => $profile->preferred_language,
                    'learning_style' => $profile->learning_style,
                    'learning_style_label' => $profile->learning_style_label,
                    'current_level' => $profile->current_level,
                    'daily_study_minutes' => $profile->daily_study_minutes,
                ],
            ]);
        }

        return back()->with('status', 'Learning preferences updated.');
    }
    /* END: updatePreferences */
}
/* END: OnboardingController */
