<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aturan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('penyakit_id');
            $table->unsignedBigInteger('gejala_id');
            $table->timestamps();

            // Foreign key
            $table->foreign('penyakit_id')
                  ->references('id')->on('penyakit')
                  ->onDelete('cascade');

            $table->foreign('gejala_id')
                  ->references('id')->on('gejala')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aturan');
    }
};
