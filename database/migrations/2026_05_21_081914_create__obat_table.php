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
        Schema::create('_obat', function (Blueprint $table) {
            $table->id();
            $table->string('nama_obat');
            $table->string('jumlah_obat');
            $table->date('tanggal_order');
            $table->date('estimasi_tiba');
            $table->enum('status', ['Diterima', 'Diproses', 'Dikirim'])->default('Diproses');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_obat');
    }
};
