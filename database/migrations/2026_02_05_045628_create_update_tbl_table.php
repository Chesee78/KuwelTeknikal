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
        Schema::create('update_tbl', function (Blueprint $table) {
            $table->unsignedBigInteger('id_update')->primary();
            $table->string('judul_update', 100);
            $table->text('deskripsi_update')->nullable();
            $table->date('tanggal_update');
            $table->unsignedBigInteger('id_game');
            $table->foreign('id_game')->references('id_game')->on('game')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('update_tbl');
    }
};
