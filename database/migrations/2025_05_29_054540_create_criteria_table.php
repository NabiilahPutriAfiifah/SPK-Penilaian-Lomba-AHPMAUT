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
         Schema::create('criteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_event')->constrained('events')->onDelete('cascade'); // foreign key ke events
            $table->foreignId('id_lomba')->constrained('lombas', 'id_lomba')->onDelete('cascade'); // foreign key ke lombas, pakai id_lomba
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('attribute')->nullable();
            $table->decimal('weight', 10, 4)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('criteria');
    }
};