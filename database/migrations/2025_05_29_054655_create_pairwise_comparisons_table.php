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
        Schema::create('pairwise_comparisons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_event')->constrained('events')->onDelete('cascade');
            $table->foreignId('id_lomba')->constrained('lombas', 'id_lomba')->onDelete('cascade');
            $table->foreignId('criteria_a_id')->constrained('criteria')->onDelete('cascade');
            $table->foreignId('criteria_b_id')->constrained('criteria')->onDelete('cascade');
            // $table->float('value');
            $table->decimal('value', 10, 4);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pairwise_comparisons');
    }
};