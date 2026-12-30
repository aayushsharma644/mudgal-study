<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* START: CreateCourseContextsTable - Stores user-specific Exam, Subject, Syllabus, and PYQ context for AI grounding */
return new class extends Migration
{
    /* START: up - Create the course_contexts table */
    public function up(): void
    {
        Schema::create('course_contexts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('exam_name', 160);
            $table->string('subject_name', 160);
            $table->longText('syllabus_text')->nullable();
            $table->longText('pyq_text')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();

            $table->index(['user_id', 'is_active']);
        });
    }
    /* END: up */

    /* START: down - Drop the course_contexts table */
    public function down(): void
    {
        Schema::dropIfExists('course_contexts');
    }
    /* END: down */
};
/* END: CreateCourseContextsTable */
