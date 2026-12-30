<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* START: CreatePracticeAttemptsTable - Stores generated quiz questions, learner answers, grading flags, and AI remediation */
return new class extends Migration
{
    /* START: up - Create the practice_attempts table */
    public function up(): void
    {
        Schema::create('practice_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('topic_id')
                ->constrained('syllabus_topics')
                ->cascadeOnDelete();
            // Stores question, options array, correct_answer, and explanation
            $table->json('question_data');
            $table->string('user_answer', 500)->nullable();
            $table->boolean('is_correct')->default(false);
            $table->text('ai_remediation')->nullable();
            $table->timestamps();

            $table->index(['topic_id', 'is_correct']);
        });
    }
    /* END: up */

    /* START: down - Drop the practice_attempts table */
    public function down(): void
    {
        Schema::dropIfExists('practice_attempts');
    }
    /* END: down */
};
/* END: CreatePracticeAttemptsTable */
