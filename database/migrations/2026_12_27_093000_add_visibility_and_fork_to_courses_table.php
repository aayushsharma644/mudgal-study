<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* START: Add GitHub-style visibility & forking columns to courses table */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('visibility', 16)->default('private')->after('goal_type');
            $table->foreignId('forked_from_course_id')
                ->nullable()
                ->after('visibility')
                ->constrained('courses')
                ->nullOnDelete();
            $table->unsignedInteger('forks_count')->default(0)->after('forked_from_course_id');
            $table->index(['visibility', 'forks_count']);
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropIndex(['visibility', 'forks_count']);
            $table->dropConstrainedForeignId('forked_from_course_id');
            $table->dropColumn(['visibility', 'forks_count']);
        });
    }
};
/* END: Add GitHub-style visibility & forking columns to courses table */
