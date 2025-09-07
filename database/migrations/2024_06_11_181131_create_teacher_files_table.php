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
        Schema::create('teacher_files', function (Blueprint $table) {
            $table->id();
            $table->string('filename');
            $table->foreignId('folder_id')->nullable()->constrained('teacher_folders')->onDelete('cascade');
            $table->foreignId('teacher_id')->nullable()->references('id')->on('teachers')->onDelete('cascade');
            $table->string('filesize')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teacher_files');
    }
};
