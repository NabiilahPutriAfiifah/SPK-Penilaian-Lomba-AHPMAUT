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
        Schema::create('kriteria_juri', function (Blueprint $table) {
            $table->id('id_kriteria');
            $table->foreignId('id_event')->constrained('events')->onDelete('cascade');
            $table->unsignedBigInteger('id_lomba');
            $table->foreign('id_lomba')->references('id_lomba')->on('lombas')->onDelete('cascade');
            $table->string('nama_kriteria');
            $table->text('deskripsi_kriteria')->nullable();
            $table->string('hasil_bobot_kriteria');
            $table->enum('jenis_kriteria', ['cost', 'benefit']);
            $table->text('alasan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kriteria_juri');
    }
};