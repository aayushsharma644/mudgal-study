<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/* START: CourseContext Model - Holds the active Exam Name, Subject Name, Syllabus text, and Previous Year Paper text for AI grounding */
class CourseContext extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'exam_name',
        'subject_name',
        'syllabus_text',
        'pyq_text',
        'is_active',
    ];

    /* START: casts - Cast boolean active flag */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
    /* END: casts */

    /* START: user - Owner of this exam/subject context */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    /* END: user */

    /* START: activeForUser - Fetch the currently active CourseContext for a given user ID */
    public static function activeForUser(?int $userId): ?self
    {
        if (! $userId) {
            return null;
        }

        return self::where('user_id', $userId)
            ->where('is_active', true)
            ->latest('updated_at')
            ->first();
    }
    /* END: activeForUser */
}
/* END: CourseContext Model */
