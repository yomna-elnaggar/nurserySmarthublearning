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
        Schema::create('tr_parent_messages', function (Blueprint $table) {
            $table->id();
            $table->text('message')->nullable();
            $table->string('file')->nullable();
            $table->integer('user_sent')->unsigned()->nullable();
            $table->boolean('is_teacher')->nullable()->default(false);
            $table->foreignId('tr_parent_chat_id')->nullable()->references('id')->on('tr_parent_chats')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tr_parent_messages');
    }
};
