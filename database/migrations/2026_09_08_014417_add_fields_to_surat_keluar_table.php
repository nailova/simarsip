<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('surat_keluar', function (Blueprint $table) {
        $table->text('isi_surat')->nullable();
        $table->text('lampiran')->nullable();
        $table->text('tembusan')->nullable();
        $table->string('penandatangan')->nullable();
        $table->string('jabatan_penandatangan')->nullable();
    });
}

    public function down(): void
{
    Schema::table('surat_keluar', function (Blueprint $table) {
        $table->dropColumn([
            'isi_surat',
            'lampiran',
            'tembusan',
            'penandatangan',
            'jabatan_penandatangan',
        ]);
    });
}
};