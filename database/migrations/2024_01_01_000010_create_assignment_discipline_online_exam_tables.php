<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->foreignId('subject_id')->constrained('subjects');
            $table->foreignId('class_id')->constrained('class_rooms');
            $table->foreignId('section_id')->nullable()->constrained('sections');
            $table->foreignId('academic_year_id')->constrained('academic_years');
            $table->foreignId('teacher_id')->constrained('teachers');
            $table->string('file_attachment')->nullable();
            $table->date('due_date');
            $table->time('due_time')->default('23:59:00');
            $table->decimal('total_marks', 5, 2)->default(100.00);
            $table->enum('status', ['active', 'closed', 'graded'])->default('active');
            $table->timestamps();
        });

        Schema::create('assignment_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained('assignments');
            $table->foreignId('student_id')->constrained('students');
            $table->string('submission_file')->nullable();
            $table->text('submission_text')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->decimal('marks_obtained', 5, 2)->nullable();
            $table->text('feedback')->nullable();
            $table->unsignedBigInteger('graded_by')->nullable();
            $table->timestamp('graded_at')->nullable();
            $table->enum('status', ['submitted', 'late', 'graded', 'returned'])->default('submitted');
            $table->timestamps();
            $table->unique(['assignment_id', 'student_id'], 'unique_submission');
        });

        Schema::create('discipline_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students');
            $table->date('incident_date');
            $table->enum('incident_type', ['behavioural', 'academic', 'attendance', 'property', 'bullying', 'other']);
            $table->enum('severity', ['minor', 'moderate', 'serious', 'critical']);
            $table->text('description');
            $table->text('action_taken')->nullable();
            $table->unsignedBigInteger('reported_by');
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->boolean('parent_notified')->default(false);
            $table->timestamp('parent_notified_at')->nullable();
            $table->date('follow_up_date')->nullable();
            $table->enum('status', ['open', 'under_review', 'resolved', 'escalated'])->default('open');
            $table->timestamps();
        });

        Schema::create('online_exams', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('subject_id')->constrained('subjects');
            $table->foreignId('class_id')->constrained('class_rooms');
            $table->foreignId('section_id')->nullable()->constrained('sections');
            $table->foreignId('academic_year_id')->constrained('academic_years');
            $table->unsignedBigInteger('created_by');
            $table->unsignedTinyInteger('duration_minutes');
            $table->decimal('total_marks', 5, 2);
            $table->decimal('pass_marks', 5, 2);
            $table->timestamp('start_time')->nullable();
            $table->timestamp('end_time')->nullable();
            $table->text('instructions')->nullable();
            $table->boolean('shuffle_questions')->default(true);
            $table->boolean('shuffle_options')->default(true);
            $table->boolean('show_result_immediately')->default(false);
            $table->enum('status', ['draft', 'published', 'active', 'closed'])->default('draft');
            $table->timestamps();
        });

        Schema::create('online_exam_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('online_exams')->cascadeOnDelete();
            $table->text('question_text');
            $table->string('option_a', 500);
            $table->string('option_b', 500);
            $table->string('option_c', 500);
            $table->string('option_d', 500);
            $table->enum('correct_option', ['a', 'b', 'c', 'd']);
            $table->decimal('marks', 4, 2)->default(1.00);
            $table->text('explanation')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('online_exam_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('online_exams');
            $table->foreignId('student_id')->constrained('students');
            $table->timestamp('started_at');
            $table->timestamp('submitted_at')->nullable();
            $table->json('answers')->nullable();
            $table->decimal('total_marks', 5, 2)->default(0);
            $table->decimal('obtained_marks', 5, 2)->default(0);
            $table->unsignedTinyInteger('correct_answers')->default(0);
            $table->unsignedTinyInteger('wrong_answers')->default(0);
            $table->enum('status', ['in_progress', 'submitted', 'timed_out'])->default('in_progress');
            $table->timestamps();
            $table->unique(['exam_id', 'student_id'], 'unique_attempt');
        });

        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students');
            $table->enum('certificate_type', ['completion', 'merit', 'participation', 'character', 'transfer', 'achievement']);
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('issued_date');
            $table->foreignId('academic_year_id')->constrained('academic_years');
            $table->unsignedBigInteger('issued_by');
            $table->string('certificate_number', 50)->unique();
            $table->string('file_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
        Schema::dropIfExists('online_exam_attempts');
        Schema::dropIfExists('online_exam_questions');
        Schema::dropIfExists('online_exams');
        Schema::dropIfExists('discipline_records');
        Schema::dropIfExists('assignment_submissions');
        Schema::dropIfExists('assignments');
    }
};
