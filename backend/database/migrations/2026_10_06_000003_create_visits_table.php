<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    // ───────── Up ─────────
    /** One row per page view, used only by the dashboard analytics. No IP address or user agent is stored. */
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->char('visitor', 40);               // HMAC of ip + user agent (cannot be reversed)
            $table->string('path', 160);
            $table->char('lang', 2)->nullable();
            $table->string('referrer', 120)->nullable(); // host only
            $table->string('device', 10);                // mobile | tablet | desktop
            $table->string('browser', 12);
            $table->char('country', 2)->nullable();      // from the CDN header when available
            $table->timestamp('created_at')->index();
            $table->index('visitor');
        });
    }
    // ───────── End of Up ─────────

    // ───────── Down ─────────
    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
    // ───────── End of Down ─────────
};
