<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    // ───────── Up ─────────
    /** Media library: images uploaded from the dashboard (the files live in public/uploads/media). */
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('file', 80)->unique(); // random file name on disk
            $table->string('name', 190);          // original name, shown in the library
            $table->unsignedInteger('size');      // bytes
            $table->timestamps();
        });
    }
    // ───────── End of Up ─────────

    // ───────── Down ─────────
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
    // ───────── End of Down ─────────
};
