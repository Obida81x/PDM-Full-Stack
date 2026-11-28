<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    // ───────── Up ─────────
    /** Portfolio projects: a few indexed columns + the whole project content as one JSON document. */
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('slug', 80)->unique();          // address of the project page (/projects/<slug>)
            $table->unsignedInteger('order')->default(0);  // position in the lists
            $table->boolean('published')->default(true);   // false = draft, hidden from the public API
            $table->json('data');                          // title, summary, gallery, results… (same shape the site reads)
            $table->timestamps();
        });
    }
    // ───────── End of Up ─────────

    // ───────── Down ─────────
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
    // ───────── End of Down ─────────
};
