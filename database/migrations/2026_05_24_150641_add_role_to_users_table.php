<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'pengelola_aset', 'peminjam'])->default('peminjam')->after('email');
            $table->string('no_hp', 20)->nullable()->after('role');
            $table->string('alamat')->nullable()->after('no_hp');
            $table->boolean('is_active')->default(true)->after('alamat');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'no_hp', 'alamat', 'is_active']);
        });
    }
};