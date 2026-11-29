
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('spt_pegawai')) {
            Schema::create('spt_pegawai', function (Blueprint $table) {
                $table->id();

                $table->foreignId('spt_id')
                    ->constrained('spt')
                    ->onDelete('cascade');

                $table->foreignId('pegawai_id')
                    ->constrained('pegawais')
                    ->onDelete('cascade');

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('spt_pegawai');
    }
};
