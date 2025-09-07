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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->date('expense_date')->nullable();
            $table->decimal('amount')->unsigned()->nullable();
            $table->text('comment')->nullable();
            $table->foreignId('employee_id')->nullable()->references('id')->on('admins')->onDelete('cascade');
            $table->foreignId('teacher_id')->nullable()->references('id')->on('teachers')->onDelete('cascade');
            $table->foreignId('nursery_id')->nullable()->references('id')->on('nurseries')->onDelete('cascade');
            $table->foreignId('invoice_type_id')->nullable()->references('id')->on('invoice_types')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
