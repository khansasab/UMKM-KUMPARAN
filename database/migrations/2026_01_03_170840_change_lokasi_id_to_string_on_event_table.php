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
        Schema::table('event', function (Blueprint $table) {
            // Drop foreign key constraint jika ada
            $table->dropForeign(['lokasi_id']);
        });
        
        Schema::table('event', function (Blueprint $table) {
            // Ubah tipe kolom menjadi string
            $table->string('lokasi_id')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('event', function (Blueprint $table) {
            // Ubah kembali ke foreignId
            $table->foreignId('lokasi_id')->change();
        });
        
        Schema::table('event', function (Blueprint $table) {
            // Tambahkan kembali foreign key constraint
            $table->foreign('lokasi_id')->references('id')->on('lokasi')->onDelete('cascade');
        });
    }
};
