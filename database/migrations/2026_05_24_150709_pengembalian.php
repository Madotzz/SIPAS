<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peminjaman_id')->unique()->constrained('peminjaman')->onDelete('restrict');
            $table->foreignId('pencatat_id')->constrained('users')->onDelete('restrict');
            $table->date('tanggal_kembali');
            $table->enum('kondisi_kembali', ['baik', 'rusak_ringan', 'rusak_berat']);
            $table->integer('hari_terlambat')->default(0);
            $table->decimal('denda', 10, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};