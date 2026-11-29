<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('spt', function (Blueprint $table) {
            $table->dropColumn([
                'nama_pegawai',
                'jabatan',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('spt', function (Blueprint $table) {
            $table->text('nama_pegawai')->nullable();
            $table->text('jabatan')->nullable();
        });
    }
};