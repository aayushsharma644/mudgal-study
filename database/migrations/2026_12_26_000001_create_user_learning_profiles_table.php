<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* START: CreateUserLearningProfilesTable - Stores each learner's language, style, level, daily goal, and optional encrypted Gemini key */
return new class extends Migration
{
    /* START: up - Create the user_learning_profiles table */
    public function up(): void
    {
        Schema::create('user_learning_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete()
                ->unique();
            $table->string('preferred_language', 60)->default('English');
            $table->enum('learning_style', [
                'visual_diagrams',
                'real_world_analogies',
                'exam_cram',
                'step_by_step_practical',
            ])->default('visual_diagrams');
            $table->enum('current_level', [
                'beginner',
                'intermediate',
                'advanced',
            ])->default('beginner');
            $table->unsignedSmallInteger('daily_study_minutes')->default(45);
            // Stored with Laravel's encrypted cast on the Eloquent model
            $table->text('custom_gemini_key')->nullable();
            $table->timestamps();
        });
    }
    /* END: up */

    /* START: down - Drop the user_learning_profiles table */
    public function down(): void
    {
        Schema::dropIfExists('user_learning_profiles');
    }
    /* END: down */
};
/* END: CreateUserLearningProfilesTable */
