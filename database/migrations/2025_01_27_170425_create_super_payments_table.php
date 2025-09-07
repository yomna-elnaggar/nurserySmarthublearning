<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use function Laravel\Prompts\table;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('super_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nursery_id')->nullable()->references('id')->on('nurseries')->onDelete('cascade');
            $table->double('total_amount')->nullable();
            $table->double('amount_paid')->nullable();
            $table->double('amount_remaining')->nullable();
            $table->string('payment_method')->nullable();
            $table->date('last_payment_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('super_payments');
    }
};
