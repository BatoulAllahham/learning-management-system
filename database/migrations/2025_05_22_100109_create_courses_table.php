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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users');
            $table->foreignId('category_id')->constrained('categories');
            $table->string('title');
            $table->text('requirements_to_start');
            $table->text('description');
            $table->boolean('is_free')->default(true);
            $table->float('price')->nullable()->default(0);
            $table->time('course_duration')->default('00:00:00');
            $table->integer('count_lessons')->nullable()->default(0);
            $table->unsignedInteger('subscribers_count')->default(0);
            $table->unsignedInteger('student_completed_count')->default(0);
            $table->enum('status', ['complete', 'incomplete'])->default('incomplete');
            $table->float('rating' )->default(0.0);
            $table->unsignedInteger('rating_count')->default(0);
            $table->string('image_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
