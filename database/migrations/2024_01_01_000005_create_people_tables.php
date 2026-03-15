<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guardians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('full_name');
            $table->enum('relation', ['father', 'mother', 'uncle', 'aunt', 'grandfather', 'grandmother', 'other'])->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('occupation', 100)->nullable();
            $table->decimal('annual_income', 10, 2)->nullable();
            $table->string('nid_number', 30)->nullable();
            $table->string('photo')->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
        });

        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('teacher_id', 20)->unique();
            $table->string('full_name');
            $table->string('full_name_bn')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('blood_group', 5)->nullable();
            $table->string('religion', 50)->nullable();
            $table->string('nid_number', 30)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('photo')->nullable();
            $table->string('designation', 100)->nullable();
            $table->string('department', 100)->nullable();
            $table->string('qualification')->nullable();
            $table->unsignedTinyInteger('experience_years')->default(0);
            $table->date('joining_date')->nullable();
            $table->string('salary_grade', 20)->nullable();
            $table->decimal('basic_salary', 10, 2)->default(0.00);
            $table->text('present_address')->nullable();
            $table->text('permanent_address')->nullable();
            $table->enum('status', ['active', 'inactive', 'on_leave', 'terminated'])->default('active');
            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('admission_id')->nullable();
            $table->string('student_id', 20)->unique();
            $table->string('roll_number', 20)->nullable();
            $table->string('full_name');
            $table->string('full_name_bn')->nullable();
            $table->date('date_of_birth');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->enum('blood_group', ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])->nullable();
            $table->string('religion', 50)->nullable();
            $table->string('nationality', 50)->default('Bangladeshi');
            $table->string('nid_number', 30)->nullable();
            $table->string('birth_certificate_number', 50)->nullable();
            $table->string('father_name');
            $table->string('mother_name');
            $table->unsignedBigInteger('guardian_id')->nullable();
            $table->text('present_address')->nullable();
            $table->text('permanent_address')->nullable();
            $table->string('previous_school')->nullable();
            $table->string('previous_class', 50)->nullable();
            $table->string('photo')->nullable();
            $table->foreignId('class_id')->nullable()->constrained('class_rooms')->nullOnDelete();
            $table->foreignId('section_id')->nullable()->constrained('sections')->nullOnDelete();
            $table->foreignId('academic_year_id')->nullable()->constrained('academic_years')->nullOnDelete();
            $table->enum('status', ['active', 'inactive', 'suspended', 'transferred', 'graduated'])->default('active');
            $table->date('joined_date')->nullable();
            $table->timestamps();

            $table->foreign('guardian_id')->references('id')->on('guardians')->nullOnDelete();
        });

        Schema::create('teacher_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('class_rooms')->cascadeOnDelete();
            $table->foreignId('section_id')->nullable()->constrained('sections')->nullOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years');
            $table->timestamps();
            $table->unique(['teacher_id', 'subject_id', 'class_id', 'section_id', 'academic_year_id'], 'unique_assignment');
        });

        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('class_rooms');
            $table->foreignId('section_id')->nullable()->constrained('sections');
            $table->foreignId('academic_year_id')->constrained('academic_years');
            $table->string('roll_number', 20)->nullable();
            $table->enum('status', ['active', 'promoted', 'detained', 'transferred'])->default('active');
            $table->timestamps();
            $table->unique(['student_id', 'academic_year_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
        Schema::dropIfExists('teacher_assignments');
        Schema::dropIfExists('students');
        Schema::dropIfExists('teachers');
        Schema::dropIfExists('guardians');
    }
};
