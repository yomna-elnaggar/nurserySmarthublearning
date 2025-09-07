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
        Schema::create('kids_invoices', function (Blueprint $table) {
            $table->id();
            // $table->string('name');
            $table->decimal('amount')->unsigned()->nullable();
            $table->text('description')->nullable();
            $table->date('invoice_date')->nullable();
            $table->foreignId('invoice_type_id')->nullable()->references('id')->on('invoice_types')->onDelete('cascade');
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
        Schema::dropIfExists('kid_invoices');
    }
};
