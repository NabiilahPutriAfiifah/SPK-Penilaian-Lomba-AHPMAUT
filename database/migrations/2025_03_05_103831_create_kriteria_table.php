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
        Schema::create('kriteria', function (Blueprint $table) {
            $table->id('id_kriteria'); 
            $table->foreignId('id_event')->references('id')->on('events')->onDelete('cascade'); 
            $table->unsignedBigInteger('id_lomba'); 
            $table->foreign('id_lomba')->references('id_lomba')->on('lombas')->onDelete('cascade'); 
            $table->string('nama_kriteria'); 
            $table->text('deskripsi_kriteria')->nullable(); 
            $table->enum('bobot_kriteria', [1, 3, 5, 7, 9]); 
            $table->enum('jenis_kriteria', ['cost', 'benefit']); 
            $table->decimal('hasil_bobot_kriteria', 8, 4)->nullable();
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kriteria');
    }
};