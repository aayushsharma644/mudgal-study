<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* START: Create course_sources table - Supports NotebookLM-style multiple sources per course with ON/OFF active toggle */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('type', 24)->default('text'); // pdf, text, image, url, youtube, syllabus, pyq
            $table->string('title', 180);
            $table->string('file_path')->nullable();
            $table->string('source_url', 500)->nullable();
            $table->longText('content_text')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_sources');
    }
};
/* END: Create course_sources table */
