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
        Schema::create('kid_attendances', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('status')->default(0);
            $table->foreignId('kid_id')->constrained('kids')->onDelete('cascade');
            $table->enum('type', ['Present', 'Absent','Holiday'])->default('Absent');
            $table->date('date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kid_attendances');
    }
};
