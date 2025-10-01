<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('lomba', function (Blueprint $table) {
            $table->id('id_lomba');
            $table->foreignId('id_event')->constrained('events')->onDelete('cascade');
            $table->string('nama_lomba');
            $table->text('deskripsi_lomba')->nullable();
            $table->string('babak');
            $table->dateTime('tanggal_mulai_lomba');
            $table->dateTime('tanggal_akhir_lomba');
            $table->dateTime('tanggal_mulai_pengumpulan')->nullable();
            $table->dateTime('tanggal_akhir_pengumpulan')->nullable();
            $table->enum('status_lomba', ['open', 'close'])->default('close');
            $table->enum('status_pengumpulan', ['open', 'close'])->default('close');
            $table->string('buku_panduan')->nullable();
            $table->string('file_1')->nullable();
            $table->string('file_2')->nullable();
            $table->string('pilih_juri')->nullable();
            $table->string('pilih_juri_opsional_1')->nullable();
            $table->string('pilih_juri_opsional_2')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('lomba');
    }
};