<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dosen', function (Blueprint $table) {
            $table->string('nidn')->nullable()->after('nip');
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->string('jenis_kelamin')->nullable();
            $table->string('agama')->nullable();
            $table->text('alamat')->nullable();
            $table->string('telepon')->nullable();
            $table->string('email')->nullable();
            $table->string('status_pegawai')->nullable();
            $table->string('unit_kerja')->nullable();
            $table->string('fakultas')->nullable();
            $table->string('pendidikan_terakhir')->nullable();
            $table->string('bidang_studi')->nullable();
            $table->string('asal_pt')->nullable();
            $table->year('tahun_lulus')->nullable();
            $table->string('no_sk_jabatan')->nullable();
            $table->string('sinta')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('dosen', function (Blueprint $table) {
            $table->dropColumn([
                'nidn',
                'tempat_lahir',
                'tanggal_lahir',
                'jenis_kelamin',
                'agama',
                'alamat',
                'telepon',
                'email',
                'status_pegawai',
                'unit_kerja',
                'fakultas',
                'pendidikan_terakhir',
                'bidang_studi',
                'asal_pt',
                'tahun_lulus',
                'no_sk_jabatan',
                'sinta',
            ]);
        });
    }
};
