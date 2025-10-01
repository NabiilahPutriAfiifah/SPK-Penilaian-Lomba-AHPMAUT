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
        Schema::create('penilaian_juri', function (Blueprint $table) {
            $table->id('id_penilaian');
            $table->unsignedBigInteger('id_juri');
            $table->unsignedBigInteger('id_event');
            $table->unsignedBigInteger('id_lomba');
            $table->unsignedBigInteger('id_kriteria');
            $table->unsignedBigInteger('id_pengumpulan');
            $table->string('nama_juri');
            $table->enum('jenis_kriteria', ['cost', 'benefit']); 
            $table->decimal('hasil_bobot_kriteria', 8, 4)->nullable();
            $table->integer('nilai_kriteria');
            $table->text('deskripsi')->nullable();
            $table->enum('status_penilaian', ['Belum Dinilai', 'Sudah Dinilai'])->default('Belum Dinilai');
            $table->timestamps();

            // Foreign Keys
            $table->foreign('id_event')->references('id')->on('events')->onDelete('cascade');
            $table->foreign('id_lomba')->references('id_lomba')->on('lombas')->onDelete('cascade');
            $table->foreign('id_kriteria')->references('id')->on('criteria')->onDelete('cascade');
            $table->foreign('id_pengumpulan')->references('id_pengumpulan')->on('pengumpulan_berkas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaian_juri');
    }
};