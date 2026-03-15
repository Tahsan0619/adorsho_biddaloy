@extends('layouts.admin')
@section('title', 'Fee Invoices')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Fee Invoices</h1>
        <div class="flex gap-2">
            <a href="{{ route('admin.fees.generate-invoices') }}" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-700">Generate Invoices</a>
            <a href="{{ route('admin.fees.reports') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Report</a>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-5 gap-3">
            <select name="class_id" class="rounded-lg border-gray-300 text-sm"><option value="">All Classes</option>@foreach($classes as $c)<option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select>
            <select name="status" class="rounded-lg border-gray-300 text-sm"><option value="">All Status</option><option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option><option value="partial" {{ request('status') == 'partial' ? 'selected' : '' }}>Partial</option><option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option><option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option></select>
            <input type="month" name="month" value="{{ request('month') }}" class="rounded-lg border-gray-300 text-sm">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Student name/roll..." class="rounded-lg border-gray-300 text-sm">
            <button class="bg-primary-600 text-white rounded-lg text-sm hover:bg-primary-700">Filter</button>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 p-4 text-center"><p class="text-sm text-gray-500">Total Due</p><p class="text-xl font-bold text-red-600">৳{{ number_format($totalDue ?? 0, 2) }}</p></div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 text-center"><p class="text-sm text-gray-500">Total Collected</p><p class="text-xl font-bold text-green-600">৳{{ number_format($totalCollected ?? 0, 2) }}</p></div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 text-center"><p class="text-sm text-gray-500">Pending</p><p class="text-xl font-bold text-yellow-600">৳{{ number_format($totalPending ?? 0, 2) }}</p></div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 text-center"><p class="text-sm text-gray-500">Overdue</p><p class="text-xl font-bold text-orange-600">{{ $overdueCount ?? 0 }}</p></div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50"><tr><th class="text-left px-4 py-3">Invoice #</th><th class="text-left px-4 py-3">Student</th><th class="text-left px-4 py-3 hidden md:table-cell">Class</th><th class="text-left px-4 py-3 hidden lg:table-cell">Category</th><th class="text-right px-4 py-3">Amount</th><th class="text-right px-4 py-3 hidden md:table-cell">Paid</th><th class="text-right px-4 py-3 hidden lg:table-cell">Fine</th><th class="text-center px-4 py-3">Status</th><th class="px-4 py-3">Actions</th></tr></thead>
                <tbody class="divide-y">
                    @forelse($invoices as $inv)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs">{{ $inv->invoice_number }}</td>
                        <td class="px-4 py-3">{{ $inv->student->user->name ?? '' }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $inv->student->classRoom->name ?? '' }}</td>
                        <td class="px-4 py-3 hidden lg:table-cell">{{ $inv->feeStructure->feeCategory->name ?? '' }}</td>
                        <td class="px-4 py-3 text-right">৳{{ number_format($inv->amount, 2) }}</td>
                        <td class="px-4 py-3 text-right hidden md:table-cell">৳{{ number_format($inv->paid_amount, 2) }}</td>
                        <td class="px-4 py-3 text-right hidden lg:table-cell text-red-600">৳{{ number_format($inv->fine_amount, 2) }}</td>
                        <td class="px-4 py-3 text-center"><span class="px-2 py-0.5 rounded text-xs font-medium {{ $inv->status === 'paid' ? 'bg-green-100 text-green-700' : ($inv->status === 'overdue' ? 'bg-red-100 text-red-700' : ($inv->status === 'partial' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-700')) }}">{{ ucfirst($inv->status) }}</span></td>
                        <td class="px-4 py-3"><a href="{{ route('admin.fees.invoices.show', $inv) }}" class="text-primary-600 hover:underline text-xs">View</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center py-8 text-gray-500">No invoices found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($invoices, 'links'))<div class="px-4 py-3 border-t">{{ $invoices->withQueryString()->links() }}</div>@endif
    </div>
</div>
@endsection
