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
        Schema::create('lombas', function (Blueprint $table) {
            $table->id('id_lomba');
            $table->foreignId('id_event')->references('id')->on('events')->onDelete('cascade');
            $table->string('nama_lomba');
            $table->text('deskripsi_lomba')->nullable();
            $table->string('babak');
            $table->dateTime('tanggal_mulai_lomba');
            $table->dateTime('tanggal_akhir_lomba');
            $table->dateTime('tanggal_mulai_pengumpulan');
            $table->dateTime('tanggal_akhir_pengumpulan');
            $table->string('turunan_lomba')->nullable();
            $table->enum('status_lomba', ['open', 'close'])->default('close');
            $table->enum('status_pengumpulan', ['open', 'close'])->default('close');
            $table->string('buku_panduan')->nullable();
            $table->string('file_1')->nullable();
            $table->string('file_2')->nullable();
            $table->string('pilih_juri')->nullable();
            $table->string('pilih_juri_opsional_1')->nullable();
            $table->string('pilih_juri_opsional_2')->nullable();
            $table->integer('jumlah_pemenang')->nullable();
            $table->dateTime('tanggal_pengumuman');
            $table->enum('status_pengumuman', ['open', 'close'])->default('close');
            $table->integer('fee')->nullable();
            $table->string('file_berita_acara')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lombas');
    }
};