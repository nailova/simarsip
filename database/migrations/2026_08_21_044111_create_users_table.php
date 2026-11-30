<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('role_id')->nullable()->constrained('roles')->nullOnDelete();
            $table->string('nama')->nullable();
            $table->string('username')->unique();
            $table->string('email')->nullable()->unique();
            $table->string('no_hp')->nullable();
            $table->string('jabatan')->nullable();
            $table->string('status')->default('aktif');
            $table->string('bidang')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};