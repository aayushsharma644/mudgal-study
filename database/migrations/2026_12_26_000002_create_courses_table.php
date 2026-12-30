<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* START: CreateCoursesTable - Stores user-created exams, university subjects, and skill tracks with optional PDF paths and JSON exam pattern */
return new class extends Migration
{
    /* START: up - Create the courses table */
    public function up(): void
        {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->enum('goal_type', [
                'competitive_exam',
                'university_exam',
                'skill_mastery',
            ])->default('competitive_exam');
            $table->string('title', 180);
            $table->string('syllabus_pdf_path', 255)->nullable();
            $table->string('past_paper_pdf_path', 255)->nullable();
            // Stores weightage breakdown, question types, and study strategy
            $table->json('exam_pattern_summary')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'goal_type']);
        });
    }
    /* END: up */

    /* START: down - Drop the courses table */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
    /* END: down */
};
/* END: CreateCoursesTable */
