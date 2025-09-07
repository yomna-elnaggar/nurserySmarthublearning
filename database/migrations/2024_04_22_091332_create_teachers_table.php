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
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone_number')->unique();
            $table->string('email')->unique()->nullable();
            $table->date('join_date')->nullable();
            $table->string('gender');
            $table->foreignId('nursery_id')->nullable()->references('id')->on('nurseries')->onDelete('cascade');
            $table->string('image')->nullable()->default('upload/teacher/teacher.png');
            $table->string('adderss')->nullable();
          	$table->decimal('base_salary', 10, 2)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('verification_code')->nullable();
            $table->integer('is_verified')->unsigned()->nullable();
            $table->enum('status', ['active', 'inactive','pending'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
