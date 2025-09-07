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
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->date('date')->nullable();
            $table->string('client_name')->nullable();
            $table->string('client_nid')->nullable();        // الرقم القومي للعميل
            $table->string('fee')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->text('signature')->nullable();

            $table->foreignId('subscription_id')->nullable()->references('id')->on('subscriptions')->onDelete('cascade');
             $table->foreignId('nursery_id')->nullable()->references('id')->on('nurseries')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
