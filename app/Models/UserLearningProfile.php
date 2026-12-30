<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/* START: UserLearningProfile Model - Persists personalized language, pedagogy style, proficiency level, daily minutes, and encrypted Gemini key */
class UserLearningProfile extends Model
{
    use HasFactory;

    public const LEARNING_STYLES = [
        'visual_diagrams' => 'Visual Diagrams',
        'real_world_analogies' => 'Real-World Analogies',
        'exam_cram' => 'Exam Cram',
        'step_by_step_practical' => 'Step-by-Step Practical',
    ];

    public const LEVELS = [
        'beginner' => 'Beginner',
        'intermediate' => 'Intermediate',
        'advanced' => 'Advanced',
    ];

    public const SUPPORTED_LANGUAGES = [
        'English',
        'Hinglish',
        'Hindi',
        'Tamil',
        'Telugu',
        'Bengali',
        'Marathi',
        'Kannada',
        'Malayalam',
        'Gujarati',
        'Punjabi',
        'Urdu',
        'Spanish',
        'French',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'preferred_language',
        'learning_style',
        'current_level',
        'daily_study_minutes',
        'custom_gemini_key',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'custom_gemini_key',
    ];

    /* START: casts - Encrypt custom Gemini API key at rest and cast numeric fields */
    protected function casts(): array
    {
        return [
            'daily_study_minutes' => 'integer',
            'custom_gemini_key' => 'encrypted',
        ];
    }
    /* END: casts */

    /* START: user - Owner of this learning profile */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    /* END: user */

    /* START: learningStyleLabel - Human-readable label for the selected learning style */
    public function getLearningStyleLabelAttribute(): string
    {
        return self::LEARNING_STYLES[$this->learning_style] ?? ucfirst(str_replace('_', ' ', $this->learning_style));
    }
    /* END: learningStyleLabel */

    /* START: currentLevelLabel - Human-readable label for the selected level */
    public function getCurrentLevelLabelAttribute(): string
    {
        return self::LEVELS[$this->current_level] ?? ucfirst($this->current_level);
    }
    /* END: currentLevelLabel */
}
/* END: UserLearningProfile Model */
