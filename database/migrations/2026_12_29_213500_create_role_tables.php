<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/* START: Create Separate Role Tables (students, teachers, admins) linked 1:1 to users auth identity */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('phone', 20)->nullable();
            $table->string('college_or_city', 160)->nullable();
            $table->string('parent_phone', 20)->nullable();
            $table->string('target_exam', 120)->nullable();
            $table->string('preferred_language', 40)->default('Hinglish');
            $table->unsignedSmallInteger('daily_study_minutes')->default(30);
            $table->string('status', 20)->default('active'); // active | suspended
            $table->timestamps();
        });

        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->text('bio')->nullable();
            $table->string('expertise', 200)->nullable();
            $table->string('qualification', 160)->nullable();
            $table->string('payout_upi', 120)->nullable();
            $table->boolean('is_verified')->default(false);
            $table->string('status', 20)->default('active'); // active | pending | suspended
            $table->timestamps();
        });

        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('role_level', 32)->default('super_admin'); // super_admin | moderator | support
            $table->string('department', 100)->default('Operations');
            $table->json('permissions')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Auto-backfill existing users into their corresponding role table(s)
        $now = now();
        $users = DB::table('users')->get();
        foreach ($users as $user) {
            $profile = DB::table('user_learning_profiles')->where('user_id', $user->id)->first();

            if (! $user->is_admin && ! $user->is_teacher) {
                DB::table('students')->updateOrInsert(
                    ['user_id' => $user->id],
                    [
                        'phone' => $user->phone ?? null,
                        'college_or_city' => $user->college_or_city ?? null,
                        'parent_phone' => $user->parent_phone ?? null,
                        'preferred_language' => $profile->preferred_language ?? 'Hinglish',
                        'daily_study_minutes' => $profile->daily_study_minutes ?? 30,
                        'status' => 'active',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }

            if ($user->is_teacher) {
                DB::table('teachers')->updateOrInsert(
                    ['user_id' => $user->id],
                    [
                        'is_verified' => true,
                        'status' => 'active',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }

            if ($user->is_admin) {
                DB::table('admins')->updateOrInsert(
                    ['user_id' => $user->id],
                    [
                        'role_level' => 'super_admin',
                        'department' => 'Operations',
                        'is_active' => true,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('admins');
        Schema::dropIfExists('teachers');
        Schema::dropIfExists('students');
    }
};
/* END: Create Separate Role Tables */
