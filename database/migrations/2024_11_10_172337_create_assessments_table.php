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
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->date('date')->nullable();
            $table->string('comment')->nullable();
            $table->json('images')->nullable();
 			$table->json('categories')->nullable();

            // $table->unsignedTinyInteger('social_activity')->nullable(); // المشاركة في الأنشطة الاجتماعية
            // $table->unsignedTinyInteger('self_initiative')->nullable(); // المبادرة الذاتية
            // $table->unsignedTinyInteger('problem_solving')->nullable(); // القدرة على حل المشاكل
            // $table->unsignedTinyInteger('following_instructions')->nullable(); // الاستماع إلى التعليمات
            // $table->unsignedTinyInteger('ethics')->nullable(); // الأخلاق
            // $table->unsignedTinyInteger('creativity')->nullable(); // الإبداع

            $table->unsignedTinyInteger('subject_percentage')->nullable();
            $table->unsignedTinyInteger('generale_percentage')->nullable();
            $table->boolean('share_with_parent')->nullable()->default(true);
            $table->foreignId('kid_id')->constrained('kids')->onDelete('cascade');
            $table->foreignId('subject_id')->nullable()->constrained('subjects')->onDelete('cascade');
            $table->foreignId('teacher_id')->nullable()->references('id')->on('teachers')->onDelete('cascade');
            $table->foreignId('nursery_id')->nullable()->references('id')->on('nurseries')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessments');
    }
};
