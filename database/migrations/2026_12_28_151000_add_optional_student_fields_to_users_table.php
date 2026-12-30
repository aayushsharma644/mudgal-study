<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* START: Add Optional Student Profile Columns - Nullable phone (future OTP), college/city, and parent phone */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 20)->nullable()->unique()->after('email');
            }
            if (! Schema::hasColumn('users', 'college_or_city')) {
                $table->string('college_or_city', 160)->nullable()->after('phone');
            }
            if (! Schema::hasColumn('users', 'parent_phone')) {
                $table->string('parent_phone', 20)->nullable()->after('college_or_city');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $drop = [];
            foreach (['phone', 'college_or_city', 'parent_phone'] as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $drop[] = $column;
                }
            }
            if (! empty($drop)) {
                $table->dropColumn($drop);
            }
        });
    }
};
/* END: Add Optional Student Profile Columns */
