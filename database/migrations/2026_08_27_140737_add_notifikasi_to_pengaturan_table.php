<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaturan', function (Blueprint $table) {
            $table->boolean('notif_surat_masuk')->default(true);
            $table->boolean('notif_disposisi')->default(true);
            $table->boolean('notif_spt')->default(false);
            $table->boolean('notif_laporan')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('pengaturan', function (Blueprint $table) {
            $table->dropColumn([
                'notif_surat_masuk',
                'notif_disposisi',
                'notif_spt',
                'notif_laporan',
            ]);
        });
    }
};