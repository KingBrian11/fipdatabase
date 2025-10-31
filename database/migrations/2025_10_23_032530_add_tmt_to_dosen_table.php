<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dosen', function (Blueprint $table) {
            $table->date('tmt_golongan')->nullable()->after('golongan');
            $table->date('tmt_jabatan')->nullable()->after('jabatan');
        });
    }

    public function down(): void
    {
        Schema::table('dosen', function (Blueprint $table) {
            $table->dropColumn(['tmt_golongan', 'tmt_jabatan']);
        });
    }
};
