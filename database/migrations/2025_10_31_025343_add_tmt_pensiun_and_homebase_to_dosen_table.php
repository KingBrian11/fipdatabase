<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dosen', function (Blueprint $table) {
            // Tambahkan kolom baru jika belum ada
            if (!Schema::hasColumn('dosen', 'masa_kerja')) {
                $table->integer('masa_kerja')->nullable()->after('tmt_golongan');
            }
            if (!Schema::hasColumn('dosen', 'tmt_pns')) {
                $table->date('tmt_pns')->nullable()->after('masa_kerja');
            }
            if (!Schema::hasColumn('dosen', 'tmt_pensiun')) {
                $table->date('tmt_pensiun')->nullable()->after('tmt_pns');
            }
            if (!Schema::hasColumn('dosen', 'homebase')) {
                $table->string('homebase')->nullable()->after('jurusan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('dosen', function (Blueprint $table) {
            $table->dropColumn(['masa_kerja', 'tmt_pns', 'tmt_pensiun', 'homebase']);
        });
    }
};
