<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->boolean('is_recurring')->default(true);
            $table->enum('frequency', ['monthly', 'quarterly', 'yearly', 'one_time'])->default('monthly');
            $table->timestamps();
        });

        Schema::create('fee_structures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fee_category_id')->constrained('fee_categories');
            $table->foreignId('class_id')->constrained('class_rooms');
            $table->foreignId('academic_year_id')->constrained('academic_years');
            $table->decimal('amount', 10, 2);
            $table->unsignedTinyInteger('due_date_day')->default(10);
            $table->decimal('late_fine_per_day', 8, 2)->default(0.00);
            $table->timestamps();
        });

        Schema::create('fee_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 30)->unique();
            $table->foreignId('student_id')->constrained('students');
            $table->foreignId('fee_structure_id')->constrained('fee_structures');
            $table->string('month_year', 7)->nullable();
            $table->decimal('amount', 10, 2);
            $table->decimal('discount', 10, 2)->default(0.00);
            $table->decimal('fine', 10, 2)->default(0.00);
            $table->decimal('total_payable', 10, 2);
            $table->date('due_date');
            $table->enum('status', ['unpaid', 'partial', 'paid', 'waived'])->default('unpaid');
            $table->timestamps();
        });

        Schema::create('fee_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('fee_invoices');
            $table->string('receipt_number', 30)->unique();
            $table->decimal('amount_paid', 10, 2);
            $table->enum('payment_method', ['cash', 'bkash', 'nagad', 'bank_transfer', 'cheque'])->default('cash');
            $table->string('transaction_id', 100)->nullable();
            $table->date('paid_date');
            $table->unsignedBigInteger('collected_by');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('salary_grades', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);
            $table->decimal('basic_salary', 10, 2);
            $table->decimal('house_allowance', 10, 2)->default(0.00);
            $table->decimal('medical_allowance', 10, 2)->default(0.00);
            $table->decimal('transport_allowance', 10, 2)->default(0.00);
            $table->timestamps();
        });

        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('teachers');
            $table->string('month_year', 7);
            $table->decimal('basic_salary', 10, 2);
            $table->decimal('allowances', 10, 2)->default(0.00);
            $table->decimal('deductions', 10, 2)->default(0.00);
            $table->decimal('gross_salary', 10, 2);
            $table->decimal('net_salary', 10, 2);
            $table->unsignedTinyInteger('absent_days')->default(0);
            $table->decimal('absent_deduction', 10, 2)->default(0.00);
            $table->decimal('bonus', 10, 2)->default(0.00);
            $table->enum('payment_status', ['pending', 'paid'])->default('pending');
            $table->date('payment_date')->nullable();
            $table->enum('payment_method', ['cash', 'bank_transfer', 'bkash', 'nagad'])->default('cash');
            $table->text('remarks')->nullable();
            $table->unsignedBigInteger('processed_by')->nullable();
            $table->timestamps();
            $table->unique(['teacher_id', 'month_year'], 'unique_payroll');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payrolls');
        Schema::dropIfExists('salary_grades');
        Schema::dropIfExists('fee_payments');
        Schema::dropIfExists('fee_invoices');
        Schema::dropIfExists('fee_structures');
        Schema::dropIfExists('fee_categories');
    }
};
