<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* START: AddPlanAndAdminColumnsToUsersTable - Adds role and subscription plan tracking to users */
return new class extends Migration
{
    /* START: up - Add is_admin, plan_type, and plan_expires_at columns */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false)->after('password');
            $table->string('plan_type', 20)->default('free')->after('is_admin');
            $table->timestamp('plan_expires_at')->nullable()->after('plan_type');

            $table->index(['plan_type', 'is_admin']);
        });
    }
    /* END: up */

    /* START: down - Roll back role and subscription columns */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['plan_type', 'is_admin']);
            $table->dropColumn(['is_admin', 'plan_type', 'plan_expires_at']);
        });
    }
    /* END: down */
};
/* END: AddPlanAndAdminColumnsToUsersTable */
