<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    if (!Schema::hasColumn('spt_pegawai', 'pegawai_id')) {
        Schema::table('spt_pegawai', function (Blueprint $table) {
            $table->foreignId('pegawai_id')
                ->constrained('pegawais')
                ->onDelete('cascade');
        });
    }
}

    /**
     * Reverse the migrations.
     */
public function down(): void
{
    if (Schema::hasColumn('spt_pegawai', 'pegawai_id')) {
        Schema::table('spt_pegawai', function (Blueprint $table) {
            $table->dropForeign(['pegawai_id']);
            $table->dropColumn('pegawai_id');
        });
    }
}
};
