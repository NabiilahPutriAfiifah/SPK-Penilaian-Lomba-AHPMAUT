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
        Schema::create('hasil_lomba', function (Blueprint $table) {
            $table->id('id_hasil_nilai');
            $table->unsignedBigInteger('id_event');
            $table->unsignedBigInteger('id_lomba');
            $table->unsignedBigInteger('id_pengumpulan');
            $table->unsignedBigInteger('id_juri')->nullable();
            $table->decimal('total_nilai', 5, 2)->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('id_event')->references('id')->on('events')->onDelete('cascade');
            $table->foreign('id_lomba')->references('id_lomba')->on('lombas')->onDelete('cascade');
            $table->foreign('id_pengumpulan')->references('id_pengumpulan')->on('pengumpulan_berkas')->onDelete('cascade');
            $table->foreign('id_juri')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_lomba');
    }
};