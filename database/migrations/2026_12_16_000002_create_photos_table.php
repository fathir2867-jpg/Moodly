<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel draft foto milik pengguna (halaman Draft Foto Saya).
     * Foto asli tidak pernah diubah; yang disimpan hanya nilai slider (adjustments).
     */
    public function up(): void
    {
        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Informasi file asli
            $table->string('original_name');
            $table->string('original_path');
            $table->string('thumbnail_path')->nullable();
            $table->string('mime_type', 50);
            $table->unsignedInteger('size');
            $table->unsignedSmallInteger('width');
            $table->unsignedSmallInteger('height');

            // Cara edit yang terakhir dipakai
            $table->enum('mode', ['otomatis', 'mood', 'manual'])->default('otomatis');
            $table->foreignId('mood_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedTinyInteger('mood_intensity')->nullable();

            // Hasil edit (non-destruktif)
            $table->json('adjustments');
            $table->json('ai_analysis')->nullable();
            $table->string('crop_ratio', 10)->nullable();
            $table->smallInteger('rotation')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'mode']);
            $table->index(['user_id', 'updated_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photos');
    }
};
