<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/* START: CourseSource Model - Represents a NotebookLM-style source attached to a course/notebook */
class CourseSource extends Model
{
    use HasFactory;

    public const TYPES = [
        'pdf' => 'PDF',
        'text' => 'Notes',
        'syllabus' => 'Syllabus',
        'pyq' => 'PYQ',
        'image' => 'Image',
        'url' => 'Web Link',
        'youtube' => 'YouTube',
    ];

    protected $fillable = [
        'course_id',
        'type',
        'title',
        'file_path',
        'source_url',
        'content_text',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /* START: course - Parent notebook/course owning this source */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
    /* END: course */

    /* START: typeLabel - Short display label for source badge */
    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? strtoupper($this->type);
    }
    /* END: typeLabel */
}
/* END: CourseSource Model */
