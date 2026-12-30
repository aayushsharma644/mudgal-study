<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* START: Traditional Course Delivery Schema (Official Teacher Courses, Video/PDF Lessons, Student Enrollments) */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->boolean('is_official')->default(false)->after('visibility')->index();
            $table->unsignedInteger('price_inr')->default(0)->after('is_official');
            $table->string('level', 32)->default('Beginner')->after('price_inr');
            $table->text('description')->nullable()->after('title');
        });

        Schema::table('syllabus_topics', function (Blueprint $table) {
            $table->string('video_url', 500)->nullable()->after('topic_title');
            $table->string('notes_pdf_path', 500)->nullable()->after('video_url');
            $table->unsignedSmallInteger('duration_minutes')->nullable()->after('notes_pdf_path');
        });

        Schema::create('course_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->timestamp('enrolled_at')->useCurrent();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'course_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_enrollments');

        Schema::table('syllabus_topics', function (Blueprint $table) {
            $table->dropColumn(['video_url', 'notes_pdf_path', 'duration_minutes']);
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['is_official', 'price_inr', 'level', 'description']);
        });
    }
};
/* END: Traditional Course Delivery Schema */
