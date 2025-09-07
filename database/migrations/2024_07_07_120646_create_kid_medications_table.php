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
        Schema::create('kid_medications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('dosage');
            $table->text('comment')->nullable();
            $table->json('Repeat')->nullable();
            $table->foreignId('kid_id')->constrained('kids')->onDelete('cascade');
            $table->foreignId('nursery_id')->nullable()->references('id')->on('nurseries')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kid_medications');
    }
};
