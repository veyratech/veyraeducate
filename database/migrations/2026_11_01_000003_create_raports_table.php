<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('raports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->foreignId('siswa_id')->constrained('users')->onDelete('cascade');
            $table->string('semester')->index();
            $table->string('tahun_ajaran')->index();
            $table->string('file_path'); // path file PDF di storage
            $table->timestamp('diterbitkan_at')->nullable();
            $table->timestamps();

            $table->unique(['school_id', 'siswa_id', 'semester', 'tahun_ajaran']);
            $table->index(['school_id', 'semester']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('raports');
    }
};
