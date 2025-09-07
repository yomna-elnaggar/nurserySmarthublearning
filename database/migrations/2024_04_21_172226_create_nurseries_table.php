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
        Schema::create('nurseries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone_number');
            $table->string('password');
            $table->string('email')->unique();
            $table->string('packages');
            $table->enum('status', ['active', 'inactive'])->default('inactive'); 
            $table->enum('payment_status', ['paid', 'unpaid'])->default('paid'); 
            $table->string('image')->nullable()->default('upload/logo/logo.png');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nurseries');
    }
};
