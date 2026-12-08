<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_aktivitas_juri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('juri_id')->constrained('juri')->cascadeOnDelete();
            $table->foreignId('pengajuan_id')->nullable()->constrained('pengajuan')->nullOnDelete();
            $table->string('aktivitas', 100);
            $table->string('tahap', 30)->nullable(); // proposal, presentasi, koreksi
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas_juri');
    }
};
