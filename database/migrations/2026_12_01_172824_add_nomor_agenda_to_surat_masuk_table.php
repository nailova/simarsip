
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('surat_masuk', 'nomor_agenda')) {
            Schema::table('surat_masuk', function (Blueprint $table) {
                $table->string('nomor_agenda')->nullable()->after('nomor_surat');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('surat_masuk', 'nomor_agenda')) {
            Schema::table('surat_masuk', function (Blueprint $table) {
                $table->dropColumn('nomor_agenda');
            });
        }
    }
};
