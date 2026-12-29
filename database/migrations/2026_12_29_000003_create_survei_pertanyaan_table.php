<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('survei_pertanyaan', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('pertanyaan', 500);
            $table->string('tipe', 30); // skala | pilihan_ganda | teks
            $table->json('opsi')->nullable(); // untuk pilihan_ganda
            $table->boolean('wajib')->default(true);
            $table->boolean('aktif')->default(true);
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });

        // Disimpan tanpa peserta_id agar anonimitas tetap terjaga
        Schema::create('survei_respon', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pertanyaan_id')->constrained('survei_pertanyaan')->cascadeOnDelete();
            $table->unsignedTinyInteger('nilai_skala')->nullable();
            $table->string('pilihan', 255)->nullable();
            $table->text('jawaban_teks')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survei_respon');
        Schema::dropIfExists('survei_pertanyaan');
    }
};
