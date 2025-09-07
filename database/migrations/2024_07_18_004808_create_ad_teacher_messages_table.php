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
        Schema::create('ad_teacher_messages', function (Blueprint $table) {
            $table->id();
            $table->text('message')->nullable();
            $table->string('file')->nullable();
            $table->integer('user_sent')->unsigned()->nullable();
            $table->boolean('is_admin')->nullable()->default(false);
            $table->foreignId('ad_teacher_chat_id')->nullable()->references('id')->on('ad_teacher_chats')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ad_teacher_messages');
    }
};
