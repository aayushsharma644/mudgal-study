<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* START: CreateSyllabusTopicsTable - Stores structured course units, priority rankings, mastery state, and cached AI lesson/diagram payloads */
return new class extends Migration
{
    /* START: up - Create the syllabus_topics table */
    public function up(): void
    {
        Schema::create('syllabus_topics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('unit_name', 160);
            $table->string('topic_title', 200);
            $table->enum('priority', [
                'high',
                'medium',
                'low',
            ])->default('medium');
            $table->unsignedInteger('order_index')->default(0);
            $table->enum('status', [
                'pending',
                'in_progress',
                'mastered',
            ])->default('pending');
            $table->longText('lesson_content')->nullable();
            $table->text('mermaid_diagram')->nullable();
            $table->timestamps();

            $table->index(['course_id', 'order_index']);
            $table->index(['course_id', 'priority']);
            $table->index(['course_id', 'status']);
        });
    }
    /* END: up */

    /* START: down - Drop the syllabus_topics table */
    public function down(): void
    {
        Schema::dropIfExists('syllabus_topics');
    }
    /* END: down */
};
/* END: CreateSyllabusTopicsTable */
