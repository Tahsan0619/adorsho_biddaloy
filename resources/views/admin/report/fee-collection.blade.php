@extends('layouts.admin')
@section('title', 'Fee Collection Report')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Fee Collection Report</h1>
        <a href="{{ route('admin.reports.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <form method="GET" class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div><label class="form-label">From Date</label><input type="date" name="from" value="{{ request('from', now()->startOfMonth()->format('Y-m-d')) }}" class="form-input"></div>
            <div><label class="form-label">To Date</label><input type="date" name="to" value="{{ request('to', now()->format('Y-m-d')) }}" class="form-input"></div>
            <div class="flex items-end"><button type="submit" class="btn-primary w-full">Filter</button></div>
        </div>
    </form>
    @if($data)
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-gray-500 text-sm">Total Collected</p><p class="text-2xl font-bold text-green-600">৳{{ number_format($data['total_collected'] ?? 0, 2) }}</p></div>
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-gray-500 text-sm">Total Invoiced</p><p class="text-2xl font-bold">৳{{ number_format($data['total_invoiced'] ?? 0, 2) }}</p></div>
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-gray-500 text-sm">Collection Rate</p><p class="text-2xl font-bold text-blue-600">{{ number_format($data['collection_rate'] ?? 0, 1) }}%</p></div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr><th class="px-4 py-3 text-left">Date</th><th class="px-4 py-3 text-left">Student</th><th class="px-4 py-3 text-left">Category</th><th class="px-4 py-3 text-left">Method</th><th class="px-4 py-3 text-right">Amount</th></tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($data['payments'] ?? [] as $p)
                <tr>
                    <td class="px-4 py-3">{{ $p['date'] ?? 'N/A' }}</td>
                    <td class="px-4 py-3 font-medium">{{ $p['student_name'] ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ $p['category'] ?? 'N/A' }}</td>
                    <td class="px-4 py-3">{{ ucfirst($p['method'] ?? 'cash') }}</td>
                    <td class="px-4 py-3 text-right font-medium">৳{{ number_format($p['amount'] ?? 0, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">No payment records found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
