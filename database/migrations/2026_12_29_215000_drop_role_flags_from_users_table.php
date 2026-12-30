<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/* START: Drop duplicate is_admin and is_teacher columns from users (Single Source of Truth: admins & teachers tables) */
return new class extends Migration
{
    public function up(): void
    {
        // Safety sync before dropping flags
        if (Schema::hasColumn('users', 'is_admin')) {
            $adminIds = DB::table('users')->where('is_admin', true)->pluck('id');
            foreach ($adminIds as $uid) {
                DB::table('admins')->updateOrInsert(
                    ['user_id' => $uid],
                    [
                        'role_level' => 'super_admin',
                        'department' => 'Operations',
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }

        if (Schema::hasColumn('users', 'is_teacher')) {
            $teacherIds = DB::table('users')->where('is_teacher', true)->pluck('id');
            foreach ($teacherIds as $uid) {
                DB::table('teachers')->updateOrInsert(
                    ['user_id' => $uid],
                    [
                        'is_verified' => true,
                        'status' => 'active',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }

        Schema::table('users', function (Blueprint $table) {
            $drops = [];
            if (Schema::hasColumn('users', 'is_admin')) {
                $drops[] = 'is_admin';
            }
            if (Schema::hasColumn('users', 'is_teacher')) {
                $drops[] = 'is_teacher';
            }
            if (! empty($drops)) {
                $table->dropColumn($drops);
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'is_admin')) {
                $table->boolean('is_admin')->default(false)->after('password');
            }
            if (! Schema::hasColumn('users', 'is_teacher')) {
                $table->boolean('is_teacher')->default(false)->after('is_admin');
            }
        });
    }
};
/* END: Drop duplicate is_admin and is_teacher columns */
