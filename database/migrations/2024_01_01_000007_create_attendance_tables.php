<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('class_rooms');
            $table->foreignId('section_id')->nullable()->constrained('sections');
            $table->foreignId('academic_year_id')->constrained('academic_years');
            $table->date('date');
            $table->enum('status', ['present', 'absent', 'late', 'excused']);
            $table->unsignedBigInteger('taken_by');
            $table->string('remarks')->nullable();
            $table->timestamps();
            $table->unique(['student_id', 'date'], 'unique_attendance');
            $table->foreign('taken_by')->references('id')->on('teachers');
        });

        Schema::create('teacher_attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('teachers');
            $table->date('date');
            $table->enum('status', ['present', 'absent', 'late', 'on_leave']);
            $table->time('check_in')->nullable();
            $table->time('check_out')->nullable();
            $table->string('remarks')->nullable();
            $table->unsignedBigInteger('recorded_by')->nullable();
            $table->timestamps();
            $table->unique(['teacher_id', 'date'], 'unique_teacher_attendance');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_attendance');
        Schema::dropIfExists('attendance');
    }
};
