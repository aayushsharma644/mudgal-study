<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* START: Create course_studio_artifacts & course_chat_messages tables for DB-backed NotebookLM Studio */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_studio_artifacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('tool_key', 48)->index();
            $table->string('title', 180);
            $table->longText('content');
            $table->unsignedSmallInteger('source_count')->default(0);
            $table->boolean('is_unread')->default(true);
            $table->timestamps();
        });

        Schema::create('course_chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role', 16)->default('user'); // user | ai
            $table->longText('content');
            $table->json('citations')->nullable();
            $table->text('thoughts')->nullable();
            $table->string('feedback', 12)->nullable(); // up | down
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_chat_messages');
        Schema::dropIfExists('course_studio_artifacts');
    }
};
/* END: Create course_studio_artifacts & course_chat_messages tables */
