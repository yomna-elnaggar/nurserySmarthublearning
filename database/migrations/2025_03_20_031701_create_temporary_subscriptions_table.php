<?php

use App\Models\Kid;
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
        Schema::create('temporary_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Kid::class)->constrained()->onDelete('cascade');
            $table->date('subscrip_date');
            $table->integer('hours');
            $table->decimal('hourly_rate', 8, 2);
            $table->decimal('total_price', 8, 2);
            $table->enum('status', ['active', 'expired'])->default('active');
            $table->foreignId('nursery_id')->nullable()->references('id')->on('nurseries')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temporary_subscriptions');
    }
};
