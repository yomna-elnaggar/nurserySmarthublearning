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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kid_id')->constrained('kids')->onDelete('cascade');
            $table->enum('activity', ['Extremely Active', 'Lightly Active','Moderately Active'])->nullable();
            $table->json('food_management')->nullable();
            $table->time('nap_from')->nullable();
            $table->time('nap_to')->nullable();
            $table->enum('toilet_type', ['Stool', 'Urine'])->nullable();
            $table->time('toilet_from')->nullable();
            $table->time('toilet_to')->nullable();
            $table->text('Comments')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
