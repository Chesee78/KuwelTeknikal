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
        Schema::create('game', function (Blueprint $table) {
            $table->unsignedBigInteger('id_game')->primary();
            $table->string('judul_game', 100);
            $table->text('deskripsi_game')->nullable();
            $table->date('tanggal');
            $table->string('gambar', 255)->nullable();
            $table->unsignedBigInteger('id_genre')->nullable();
            $table->unsignedBigInteger('id_user')->nullable();
            $table->foreign('id_genre')->references('id_genre')->on('genre')->onDelete('set null');
            $table->foreign('id_user')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('game');
    }
};
