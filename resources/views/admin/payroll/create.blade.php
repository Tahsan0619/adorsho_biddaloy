@extends('layouts.admin')
@section('title', 'Generate Payroll')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Generate Payroll</h1>
        <a href="{{ route('admin.payroll.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <form method="POST" action="{{ route('admin.payroll.generate') }}" class="bg-white rounded-xl border border-gray-200 p-6 space-y-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label class="form-label">Teacher *</label>
                <select name="teacher_id" required class="form-select">
                    <option value="">Select Teacher</option>
                    @foreach($teachers as $t)
                        <option value="{{ $t->id }}">{{ $t->full_name }} — {{ $t->designation ?? '' }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Salary Grade *</label>
                <select name="salary_grade_id" required class="form-select">
                    <option value="">Select Grade</option>
                    @foreach($salaryGrades as $g)
                        <option value="{{ $g->id }}">{{ $g->name }} — ৳{{ number_format($g->basic_salary) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Month *</label>
                <input type="month" name="month" value="{{ old('month', date('Y-m')) }}" required class="form-input">
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div><label class="form-label">Bonus</label><input type="number" name="bonus" value="{{ old('bonus', 0) }}" min="0" step="0.01" class="form-input"></div>
            <div><label class="form-label">Deduction</label><input type="number" name="deduction" value="{{ old('deduction', 0) }}" min="0" step="0.01" class="form-input"></div>
            <div><label class="form-label">Tax</label><input type="number" name="tax" value="{{ old('tax', 0) }}" min="0" step="0.01" class="form-input"></div>
            <div><label class="form-label">Status</label><select name="status" class="form-select"><option value="pending">Pending</option><option value="paid">Paid</option></select></div>
        </div>
        <div>
            <label class="form-label">Note</label>
            <textarea name="note" rows="2" class="form-input" placeholder="Optional payroll note">{{ old('note') }}</textarea>
        </div>
        <div class="flex justify-end">
            <button type="submit" class="btn-primary">Generate Payroll</button>
        </div>
    </form>
</div>
@endsection
