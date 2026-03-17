<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->engine = 'InnoDB'; // ensure foreign keys work
            $table->id();

            // Use unsignedBigInteger to match students.id and courses.id
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('course_id');

            $table->timestamps();

            // Foreign keys
            $table->foreign('student_id')
                  ->references('id')->on('students')
                  ->onDelete('cascade');

            $table->foreign('course_id')
                  ->references('id')->on('courses')
                  ->onDelete('cascade');

            // Prevent duplicate enrollments
            $table->unique(['student_id', 'course_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};