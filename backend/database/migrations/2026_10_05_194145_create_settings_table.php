<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    // ───────── Up ─────────
    /** Key / value store; the whole editable site document (texts, contact, slider, settings, story) lives under the key `site`. */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key', 50)->primary();
            $table->longText('value');
            $table->timestamps();
        });
    }
    // ───────── End of Up ─────────

    // ───────── Down ─────────
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
    // ───────── End of Down ─────────
};
