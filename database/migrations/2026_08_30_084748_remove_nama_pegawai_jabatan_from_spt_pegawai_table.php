<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('spt_pegawai', 'nama_pegawai')) {
            Schema::table('spt_pegawai', function (Blueprint $table) {
                $table->dropColumn('nama_pegawai');
            });
        }

        if (Schema::hasColumn('spt_pegawai', 'jabatan')) {
            Schema::table('spt_pegawai', function (Blueprint $table) {
                $table->dropColumn('jabatan');
            });
        }
    }

    public function down(): void
    {
        Schema::table('spt_pegawai', function (Blueprint $table) {
            if (!Schema::hasColumn('spt_pegawai', 'nama_pegawai')) {
                $table->string('nama_pegawai')->nullable();
            }

            if (!Schema::hasColumn('spt_pegawai', 'jabatan')) {
                $table->string('jabatan')->nullable();
            }
        });
    }
};