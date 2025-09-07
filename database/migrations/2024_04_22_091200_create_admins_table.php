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
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone_number');
            $table->string('email')->unique();
            $table->string('password');
          	$table->decimal('base_salary', 10, 2)->nullable();
            $table->date('join_date')->nullable();
            $table->string('gender')->nullable();
            $table->string('adderss')->nullable();
            $table->date('birth_date')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('inactive'); 
            $table->string('image')->nullable()->default('upload/admin/admin.png');
            $table->foreignId('nursery_id')->nullable()->references('id')->on('nurseries')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
