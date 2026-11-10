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
    Schema::create('items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('category_id')->constrained();
        $table->enum('jenis_laporan', ['hilang', 'ditemukan']);
        $table->string('nama_barang', 100);
        $table->text('deskripsi');
        $table->string('foto')->nullable();
        $table->string('lokasi', 150);
        $table->date('tanggal_kejadian');
        $table->enum('status', ['hilang', 'ditemukan', 'proses_klaim', 'dikembalikan']);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
