<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/* START: PracticeAttempt Model - Records a single generated quiz question, user response, grading status, and AI remediation */
class PracticeAttempt extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'topic_id',
        'question_data',
        'user_answer',
        'is_correct',
        'ai_remediation',
    ];

    /* START: casts - Decode question JSON and cast correctness boolean */
    protected function casts(): array
    {
        return [
            'question_data' => 'array',
            'is_correct' => 'boolean',
        ];
    }
    /* END: casts */

    /* START: topic - Associated syllabus topic */
    public function topic(): BelongsTo
    {
        return $this->belongsTo(SyllabusTopic::class, 'topic_id');
    }
    /* END: topic */
}
/* END: PracticeAttempt Model */
