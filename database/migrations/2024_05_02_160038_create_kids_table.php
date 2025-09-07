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
        Schema::create('kids', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('gender')->nullable();
            $table->string('religion')->nullable();
            $table->string('address')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('image')->default('upload/kid/kid.png');
            $table->enum('status', ['active', 'inactive','pending'])->default('active');
            $table->string('blood_type')->nullable();
            $table->string('allergies')->nullable(); 
            $table->string('medication')->nullable();
            $table->string('name_of_emergency')->nullable();
            $table->string('number_of_emergency')->nullable();
            $table->foreignId('classroom_id')->nullable()->references('id')->on('classrooms')->onDelete('cascade');
            $table->foreignId('parent_id')->nullable()->references('id')->on('parents')->onDelete('cascade');
            $table->foreignId('nursery_id')->nullable()->references('id')->on('nurseries')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kids');
    }
};
