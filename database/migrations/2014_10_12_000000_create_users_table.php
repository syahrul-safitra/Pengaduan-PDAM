<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel pengguna: menampung akun Admin (petugas PDAM) dan Pelanggan.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('no_pelanggan', 20)->nullable()->unique(); // khusus pelanggan, dipakai untuk login
            $table->string('email')->nullable()->unique();             // wajib untuk admin, opsional untuk pelanggan
            $table->string('no_hp', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->enum('role', ['admin', 'pelanggan'])->default('pelanggan');
            $table->boolean('is_active')->default(true);
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
