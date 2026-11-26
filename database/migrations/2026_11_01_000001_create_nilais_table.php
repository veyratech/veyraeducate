<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->foreignId('siswa_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('mata_pelajaran_id')->constrained('mata_pelajarans')->onDelete('cascade');
            $table->foreignId('guru_id')->constrained('users')->onDelete('cascade');
            $table->string('semester')->index(); // contoh: Ganjil 2026/2027
            $table->string('jenis_nilai')->index(); // contoh: UTS, UAS, Tugas, UH
            $table->decimal('nilai', 5, 2); // 0-100
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'siswa_id']);
            $table->index(['school_id', 'mata_pelajaran_id']);
            $table->index(['school_id', 'semester']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilais');
    }
};
