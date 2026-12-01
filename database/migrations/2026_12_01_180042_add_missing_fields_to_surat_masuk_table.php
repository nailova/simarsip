
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('surat_masuk', 'alamat_pengirim')) {
            Schema::table('surat_masuk', function (Blueprint $table) {
                $table->string('alamat_pengirim')->nullable();
            });
        }

        if (!Schema::hasColumn('surat_masuk', 'sifat_surat')) {
            Schema::table('surat_masuk', function (Blueprint $table) {
                $table->string('sifat_surat')->nullable();
            });
        }

        if (!Schema::hasColumn('surat_masuk', 'klasifikasi')) {
            Schema::table('surat_masuk', function (Blueprint $table) {
                $table->string('klasifikasi')->nullable();
            });
        }

        if (!Schema::hasColumn('surat_masuk', 'file_surat')) {
            Schema::table('surat_masuk', function (Blueprint $table) {
                $table->string('file_surat')->nullable();
            });
        }

        if (!Schema::hasColumn('surat_masuk', 'arahan_pimpinan')) {
            Schema::table('surat_masuk', function (Blueprint $table) {
                $table->text('arahan_pimpinan')->nullable();
            });
        }
    }

    public function down(): void
    {
        $columns = [
            'alamat_pengirim',
            'sifat_surat',
            'klasifikasi',
            'file_surat',
            'arahan_pimpinan',
        ];

        foreach ($columns as $column) {
            if (Schema::hasColumn('surat_masuk', $column)) {
                Schema::table('surat_masuk', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }
};
