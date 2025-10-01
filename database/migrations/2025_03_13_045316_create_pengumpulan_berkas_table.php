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
        Schema::create('pengumpulan_berkas', function (Blueprint $table) {
            $table->id('id_pengumpulan');
            $table->foreignId('id_user')->references('id')->on('users')->onDelete('cascade');  
            $table->foreignId('id_event')->references('id')->on('events')->onDelete('cascade'); 
            $table->unsignedBigInteger('id_lomba'); 
            $table->foreign('id_lomba')->references('id_lomba')->on('lombas')->onDelete('cascade');
            $table->string('nama_tim');
            $table->string('email_ketua');
            $table->string('no_telp_ketua');
            $table->string('institusi')->nullable();
            $table->string('lomba_diikuti');
            $table->json('file_berkas_lomba')->nullable();
            $table->string('status')->nullable();
            $table->enum('status_penilaian', ['Belum Dinilai', 'Sudah Dinilai'])->default('Belum Dinilai');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengumpulan_berkas');
    }
};