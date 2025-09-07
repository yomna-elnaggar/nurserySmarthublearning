<?php

use App\Models\Kid;
use App\Models\Plan;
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
        Schema::create('permanent_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Kid::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(Plan::class)->constrained()->onDelete('cascade');
            // $table->decimal('price', 8, 2);
            $table->decimal('paid_amount', 8, 2);
            $table->decimal('remaining_amount', 8, 2);
            $table->enum('payment_type', ['cash', 'card', 'bank_transfer'])->default('cash');
            $table->enum('status', ['active', 'expired', 'canceled'])->default('active');
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('remaining_days');
            $table->date('payment_date');

            $table->foreignId('nursery_id')->nullable()->references('id')->on('nurseries')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permanent_subscriptions');
    }
};
