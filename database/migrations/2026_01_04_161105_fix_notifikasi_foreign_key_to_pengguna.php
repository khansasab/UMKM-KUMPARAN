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
        Schema::table('notifikasi', function (Blueprint $table) {
            // Drop foreign key constraint yang lama (ke users)
            $table->dropForeign(['pengguna_id']);
        });
        
        Schema::table('notifikasi', function (Blueprint $table) {
            // Tambahkan foreign key constraint baru (ke pengguna)
            $table->foreign('pengguna_id')->references('id')->on('pengguna')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notifikasi', function (Blueprint $table) {
            // Drop foreign key constraint ke pengguna
            $table->dropForeign(['pengguna_id']);
        });
        
        Schema::table('notifikasi', function (Blueprint $table) {
            // Kembalikan ke users (jika diperlukan)
            $table->foreign('pengguna_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
};
