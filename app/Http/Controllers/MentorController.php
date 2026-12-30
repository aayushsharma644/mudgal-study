<?php

namespace App\Http\Controllers;

use App\Services\MentorEngine;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/* START: MentorController - Dedicated Proactive AI Mentor Hub & Daily Study Goal Adjustment */
class MentorController extends Controller
{
    public function index(Request $request, MentorEngine $mentorEngine): View
    {
        $user = $request->user();
        $mentor = $mentorEngine->buildFor($user);

        return view('mentor.index', [
            'mentor' => $mentor,
            'switcherCourses' => $user->courses()->select('id', 'title', 'goal_type')->latest('updated_at')->limit(6)->get(),
        ]);
    }

    public function updateGoal(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'daily_study_minutes' => ['required', 'integer', 'min:15', 'max:360'],
        ]);

        $request->user()->learningProfile()->updateOrCreate(
            ['user_id' => $request->user()->id],
            ['daily_study_minutes' => (int) $validated['daily_study_minutes']]
        );

        return back()->with('status', 'Daily Mentor target updated to ' . $validated['daily_study_minutes'] . ' min/day!');
    }
}
/* END: MentorController */
