<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nisn')->nullable()->index()->after('phone');
            $table->string('nis')->nullable()->index()->after('nisn');
            $table->string('nuptk')->nullable()->index()->after('nis');
            $table->string('jenis_kelamin')->nullable()->after('nuptk'); // L/P
            $table->string('tempat_lahir')->nullable()->after('jenis_kelamin');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->string('tingkat_kelas')->nullable()->after('tanggal_lahir');
            $table->string('rombel')->nullable()->after('tingkat_kelas');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'nisn', 'nis', 'nuptk', 'jenis_kelamin', 'tempat_lahir',
                'tanggal_lahir', 'tingkat_kelas', 'rombel',
            ]);
        });
    }
};
