<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('pendaftaran_peserta', function (Blueprint $table) {
            $table->id('id_pendaftaran');    
            $table->foreignId('id_user')->references('id')->on('users')->onDelete('cascade');  
            $table->foreignId('id_event')->references('id')->on('events')->onDelete('cascade'); 
            $table->unsignedBigInteger('id_lomba'); 
            $table->foreign('id_lomba')->references('id_lomba')->on('lombas')->onDelete('cascade'); 
            $table->string('nama_tim');
            $table->string('email_ketua');
            $table->string('no_telp_ketua');
            $table->integer('jumlah_tim');
            $table->string('institusi')->nullable();
            $table->json('anggota_tim'); // JSON: array nama & NIM
            $table->json('foto_anggota'); // JSON: array path foto
            $table->json('email_anggota'); // JSON: array email anggota
            $table->string('lomba_diikuti');
            $table->string('bukti_transfer')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
        });
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_peserta');
    }
};