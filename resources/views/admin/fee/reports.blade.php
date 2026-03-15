@extends('layouts.admin')
@section('title', 'Fee Reports')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Fee Reports</h1>
        <a href="{{ route('admin.fees.invoices') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 p-6 text-center">
            <p class="text-gray-500 text-sm">Total Collected (This Month)</p>
            <p class="text-2xl font-bold text-green-600">৳{{ number_format($monthlyCollection ?? 0, 2) }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-6 text-center">
            <p class="text-gray-500 text-sm">Unpaid Invoices</p>
            <p class="text-2xl font-bold text-red-600">{{ $unpaidInvoices->count() ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-6 text-center">
            <p class="text-gray-500 text-sm">Total Due Amount</p>
            <p class="text-2xl font-bold text-yellow-600">৳{{ number_format($unpaidInvoices->sum('amount') - $unpaidInvoices->sum('paid_amount'), 2) }}</p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="text-lg font-semibold mb-4">Unpaid / Partially Paid Invoices</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left">Student</th>
                        <th class="px-4 py-3 text-left">Class</th>
                        <th class="px-4 py-3 text-left">Category</th>
                        <th class="px-4 py-3 text-right">Amount</th>
                        <th class="px-4 py-3 text-right">Paid</th>
                        <th class="px-4 py-3 text-right">Due</th>
                        <th class="px-4 py-3 text-left">Due Date</th>
                        <th class="px-4 py-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($unpaidInvoices as $inv)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $inv->student->full_name ?? 'N/A' }}</td>
                        <td class="px-4 py-3">{{ $inv->student->class->name ?? 'N/A' }}</td>
                        <td class="px-4 py-3">{{ $inv->feeStructure->category->name ?? 'N/A' }}</td>
                        <td class="px-4 py-3 text-right">৳{{ number_format($inv->amount, 2) }}</td>
                        <td class="px-4 py-3 text-right">৳{{ number_format($inv->paid_amount ?? 0, 2) }}</td>
                        <td class="px-4 py-3 text-right font-medium text-red-600">৳{{ number_format($inv->amount - ($inv->paid_amount ?? 0), 2) }}</td>
                        <td class="px-4 py-3 {{ $inv->due_date < now() ? 'text-red-600' : '' }}">{{ $inv->due_date?->format('d/m/Y') }}</td>
                        <td class="px-4 py-3"><a href="{{ route('admin.fees.invoices.show', $inv) }}" class="text-primary-600 hover:underline">View</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="px-4 py-8 text-center text-gray-500">No unpaid invoices found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
