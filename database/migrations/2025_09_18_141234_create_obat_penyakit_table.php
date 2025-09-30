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
        Schema::create('obat_penyakit', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('obat_id');     // relasi ke tabel obat
            $table->unsignedBigInteger('penyakit_id'); // relasi ke tabel penyakit

            // foreign key
            $table->foreign('obat_id')->references('id')->on('obat')->onDelete('cascade');
            $table->foreign('penyakit_id')->references('id')->on('penyakit')->onDelete('cascade');

            $table->timestamps(); // optional, biar tau kapan relasi dibuat/diupdate
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obat_penyakit');
    }
};
