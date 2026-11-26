<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mata_pelajarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->string('kode')->index(); // contoh: MTP, BIN, MTK
            $table->string('nama'); // contoh: Matematika, Bahasa Indonesia
            $table->text('deskripsi')->nullable();
            $table->timestamps();

            $table->unique(['school_id', 'kode']);
            $table->index('nama');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mata_pelajarans');
    }
};
