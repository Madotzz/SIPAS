<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->string('kode_peminjaman')->unique();
            $table->foreignId('aset_id')->constrained('aset')->onDelete('restrict');
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict'); // peminjam
            $table->foreignId('pencatat_id')->constrained('users')->onDelete('restrict'); // admin/pengelola
            $table->date('tanggal_pinjam');
            $table->date('tanggal_rencana_kembali');
            $table->text('keperluan');
            $table->enum('status', ['aktif', 'dikembalikan', 'terlambat', 'dibatalkan'])->default('aktif');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};