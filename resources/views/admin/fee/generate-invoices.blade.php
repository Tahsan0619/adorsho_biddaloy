@extends('layouts.admin')
@section('title', 'Generate Fee Invoices')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Generate Fee Invoices</h1>
        <a href="{{ route('admin.fees.invoices') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <form method="POST" action="{{ route('admin.fees.generate-invoices.post') }}" class="bg-white rounded-xl border border-gray-200 p-6 space-y-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div>
                <label class="form-label">Class *</label>
                <select name="class_id" required class="form-select">
                    <option value="">All Classes</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Fee Structure *</label>
                <select name="fee_structure_id" required class="form-select">
                    <option value="">Select Structure</option>
                    @foreach($structures as $s)
                        <option value="{{ $s->id }}">{{ $s->category->name ?? '' }} — {{ $s->class->name ?? '' }} (৳{{ number_format($s->amount) }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Due Date *</label>
                <input type="date" name="due_date" value="{{ old('due_date') }}" required class="form-input">
            </div>
        </div>
        <div>
            <label class="form-label">Month *</label>
            <input type="month" name="month" value="{{ old('month', date('Y-m')) }}" required class="form-input max-w-xs">
        </div>
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-sm text-yellow-700">
            <strong>Note:</strong> This will generate invoices for all active students in the selected class. Students who already have invoices for the same structure and month will be skipped.
        </div>
        <div class="flex justify-end">
            <button type="submit" class="btn-primary" onclick="return confirm('Generate invoices for all students in the selected class?')">Generate Invoices</button>
        </div>
    </form>
</div>
@endsection
