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
        Schema::create('chats', function (Blueprint $table) {
            $table->id();
            $table->text('last_message')->nullable();
            $table->foreignId('ad_teacher_chat_id')->nullable()->references('id')->on('ad_teacher_chats')->onDelete('cascade');
            $table->foreignId('ad_parent_chat_id')->nullable()->references('id')->on('ad_parent_chats')->onDelete('cascade');
            $table->foreignId('tr_parent_chat_id')->nullable()->references('id')->on('tr_parent_chats')->onDelete('cascade');
            $table->foreignId('nursery_id')->nullable()->references('id')->on('nurseries')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chats');
    }
};
