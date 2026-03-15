<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('routines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('class_rooms')->cascadeOnDelete();
            $table->foreignId('section_id')->nullable()->constrained('sections');
            $table->foreignId('academic_year_id')->constrained('academic_years');
            $table->enum('day_of_week', ['saturday', 'sunday', 'monday', 'tuesday', 'wednesday', 'thursday']);
            $table->unsignedTinyInteger('period_number');
            $table->time('start_time');
            $table->time('end_time');
            $table->foreignId('subject_id')->constrained('subjects');
            $table->foreignId('teacher_id')->constrained('teachers');
            $table->string('room', 50)->nullable();
            $table->timestamps();
        });

        Schema::create('library_books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author')->nullable();
            $table->string('isbn', 20)->nullable();
            $table->string('publisher', 150)->nullable();
            $table->string('edition', 50)->nullable();
            $table->string('category', 100)->nullable();
            $table->unsignedTinyInteger('total_copies')->default(1);
            $table->unsignedTinyInteger('available_copies')->default(1);
            $table->string('shelf_location', 50)->nullable();
            $table->string('cover_image')->nullable();
            $table->timestamps();
        });

        Schema::create('book_borrows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('library_books');
            $table->enum('borrower_type', ['student', 'teacher']);
            $table->unsignedBigInteger('borrower_id');
            $table->date('issued_date');
            $table->date('due_date');
            $table->date('return_date')->nullable();
            $table->decimal('fine_amount', 8, 2)->default(0.00);
            $table->enum('status', ['borrowed', 'returned', 'overdue'])->default('borrowed');
            $table->unsignedBigInteger('issued_by');
            $table->timestamps();
        });

        Schema::create('transport_routes', function (Blueprint $table) {
            $table->id();
            $table->string('route_name', 100);
            $table->string('vehicle_number', 30)->nullable();
            $table->string('driver_name', 100)->nullable();
            $table->string('driver_phone', 20)->nullable();
            $table->decimal('monthly_fee', 10, 2)->default(0.00);
            $table->json('stops')->nullable();
            $table->timestamps();
        });

        Schema::create('student_transports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students');
            $table->foreignId('route_id')->constrained('transport_routes');
            $table->string('pickup_stop', 100)->nullable();
            $table->foreignId('academic_year_id')->constrained('academic_years');
            $table->timestamps();
            $table->unique(['student_id', 'academic_year_id'], 'unique_transport');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_transports');
        Schema::dropIfExists('transport_routes');
        Schema::dropIfExists('book_borrows');
        Schema::dropIfExists('library_books');
        Schema::dropIfExists('routines');
    }
};
