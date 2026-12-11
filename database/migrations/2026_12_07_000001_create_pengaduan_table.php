<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel pengaduan yang dikirim pelanggan.
     */
    public function up(): void
    {
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique(); // contoh: ADU-20261207-001
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('kategori', 20);       // lihat Pengaduan::KATEGORI
            $table->string('judul', 100);
            $table->text('deskripsi');
            $table->string('lokasi');
            $table->string('foto')->nullable();   // path relatif di public/uploads, mis. pengaduan/abc.jpg
            $table->string('status', 20)->default('menunggu')->index(); // lihat Pengaduan::STATUS
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};
