<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    // ───────── Up ─────────
    /** Dashboard accounts log in with a username and have a role (owner / editor / viewer). */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 50)->unique()->after('name');
            $table->string('role', 10)->default('editor')->after('password');
            $table->boolean('active')->default(true)->after('role');
            $table->timestamp('last_login_at')->nullable()->after('active');
            $table->string('email')->nullable()->change(); // e-mail is optional for dashboard accounts
        });
    }
    // ───────── End of Up ─────────

    // ───────── Down ─────────
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'role', 'active', 'last_login_at']);
            $table->string('email')->nullable(false)->change();
        });
    }
    // ───────── End of Down ─────────
};
