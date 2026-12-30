<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* START: AddSocialColumnsToUsersTable - Adds nullable OAuth provider columns for Google and GitHub login */
return new class extends Migration
{
    /* START: up - Add provider and provider_id columns */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('provider', 32)->nullable()->after('password');
            $table->string('provider_id', 191)->nullable()->after('provider');

            $table->index(['provider', 'provider_id']);
        });
    }
    /* END: up */

    /* START: down - Remove OAuth provider columns */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['provider', 'provider_id']);
            $table->dropColumn(['provider', 'provider_id']);
        });
    }
    /* END: down */
};
/* END: AddSocialColumnsToUsersTable */
