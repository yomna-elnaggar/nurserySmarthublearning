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
        Schema::create('parents', function (Blueprint $table) {
            $table->id();
            $table->string('father_name');
            $table->string('mother_name')->nullable();
            $table->string('father_phone_number');
            $table->string('mother_phone_number')->nullable();
            $table->string('father_email')->nullable();
            $table->string('mother_email')->nullable();
            $table->string('pickup_phone_number')->nullable();
            $table->string('pickup_name')->nullable();
            $table->string('pickup_relation')->nullable();
            $table->string('pickup_email')->nullable();
            $table->string('adderss')->nullable();
            $table->string('verification_code')->nullable();
            $table->integer('is_verified')->unsigned()->nullable();
            $table->foreignId('nursery_id')->nullable()->references('id')->on('nurseries')->onDelete('cascade');
            $table->enum('status', ['active', 'unactive'])->default('active');
            $table->string('image')->nullable()->default('upload/parent/parent.png');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parents');
    }
};
