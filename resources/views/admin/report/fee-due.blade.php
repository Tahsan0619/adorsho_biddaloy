@extends('layouts.admin')
@section('title', 'Fee Due Report')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Fee Due Report</h1>
        <a href="{{ route('admin.reports.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <form method="GET" class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="form-label">Class</label>
                <select name="class_id" class="form-select">
                    <option value="">All Classes</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end"><button type="submit" class="btn-primary w-full md:w-auto">Filter</button></div>
        </div>
    </form>
    @if($data)
    <div class="bg-white rounded-xl border border-gray-200 p-4 text-center">
        <p class="text-gray-500 text-sm">Total Due Amount</p>
        <p class="text-3xl font-bold text-red-600">৳{{ number_format($data['total_due'] ?? 0, 2) }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr><th class="px-4 py-3 text-left">Student</th><th class="px-4 py-3 text-left">Class</th><th class="px-4 py-3 text-left">Category</th><th class="px-4 py-3 text-right">Invoice Amount</th><th class="px-4 py-3 text-right">Paid</th><th class="px-4 py-3 text-right">Due</th><th class="px-4 py-3 text-left">Due Date</th></tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($data['records'] ?? [] as $r)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $r['student_name'] ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ $r['class_name'] ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ $r['category'] ?? 'N/A' }}</td>
                    <td class="px-4 py-3 text-right">৳{{ number_format($r['amount'] ?? 0, 2) }}</td>
                    <td class="px-4 py-3 text-right">৳{{ number_format($r['paid'] ?? 0, 2) }}</td>
                    <td class="px-4 py-3 text-right font-medium text-red-600">৳{{ number_format($r['due'] ?? 0, 2) }}</td>
                    <td class="px-4 py-3 {{ isset($r['overdue']) && $r['overdue'] ? 'text-red-600 font-medium' : '' }}">{{ $r['due_date'] ?? 'N/A' }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">No due records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
