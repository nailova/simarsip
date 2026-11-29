<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('disposisis', function (Blueprint $table) {
            $table->string('status_persetujuan')
                ->default('menunggu')
                ->after('status');

            $table->string('disetujui_oleh')
                ->nullable()
                ->after('status_persetujuan');

            $table->timestamp('disetujui_at')
                ->nullable()
                ->after('disetujui_oleh');
        });
    }

    public function down(): void
    {
        Schema::table('disposisis', function (Blueprint $table) {
            $table->dropColumn([
                'status_persetujuan',
                'disetujui_oleh',
                'disetujui_at',
            ]);
        });
    }
};