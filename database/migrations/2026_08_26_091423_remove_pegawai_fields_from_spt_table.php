<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('spt', 'nama_pegawai')) {
            Schema::table('spt', function (Blueprint $table) {
                $table->dropColumn('nama_pegawai');
            });
        }

        if (Schema::hasColumn('spt', 'jabatan')) {
            Schema::table('spt', function (Blueprint $table) {
                $table->dropColumn('jabatan');
            });
        }
    }

    public function down(): void
    {
        Schema::table('spt', function (Blueprint $table) {
            if (!Schema::hasColumn('spt', 'nama_pegawai')) {
                $table->text('nama_pegawai')->nullable();
            }

            if (!Schema::hasColumn('spt', 'jabatan')) {
                $table->text('jabatan')->nullable();
            }
        });
    }
};