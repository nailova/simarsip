<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    if (!Schema::hasTable('spt')) {
        Schema::create('spt', function (Blueprint $table) {
            $table->id();

            $table->string('nomor_spt');
            $table->date('tanggal_spt');
            $table->text('dasar_spt')->nullable();

    
        
            $table->text('tujuan_tugas')->nullable();

            $table->text('maksud_tugas');
            $table->string('tempat_tugas')->nullable();

            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');

            $table->string('file_spt')->nullable();

            $table->enum('status', [
                'draft',
                'diperiksa',
                'disetujui',
                'dikirim',
                'diarsipkan'
            ])->default('draft');

            $table->string('dibuat_oleh')->nullable();
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }
}
    public function down(): void
    {
        Schema::dropIfExists('spt');
    }
};