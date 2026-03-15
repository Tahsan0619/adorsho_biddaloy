@extends('layouts.guardian')
@section('title', $child->user->name . ' - Fees')
@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('guardian.dashboard') }}" class="text-gray-500 hover:text-gray-700"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $child->user->name }}'s Fees</h1>
            <p class="text-sm text-gray-500">{{ $child->classRoom->name ?? '' }} | {{ $child->section->name ?? '' }}</p>
        </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-xs text-gray-500">Total</p><p class="text-xl font-bold text-gray-900">৳{{ number_format($totalFees ?? 0) }}</p></div>
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-xs text-gray-500">Paid</p><p class="text-xl font-bold text-green-600">৳{{ number_format($totalPaid ?? 0) }}</p></div>
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-xs text-gray-500">Due</p><p class="text-xl font-bold text-red-600">৳{{ number_format($totalDue ?? 0) }}</p></div>
        <div class="bg-white rounded-xl border p-4 text-center"><p class="text-xs text-gray-500">Overdue</p><p class="text-xl font-bold text-orange-600">{{ $overdueCount ?? 0 }}</p></div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="text-left px-4 py-3">Invoice #</th>
                    <th class="text-left px-4 py-3">Fee Type</th>
                    <th class="text-left px-4 py-3 hidden sm:table-cell">Month</th>
                    <th class="text-right px-4 py-3">Amount</th>
                    <th class="text-right px-4 py-3">Due</th>
                    <th class="text-center px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($invoices ?? [] as $invoice)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $invoice->invoice_number }}</td>
                    <td class="px-4 py-3">{{ $invoice->feeCategory->name ?? '' }}</td>
                    <td class="px-4 py-3 hidden sm:table-cell">{{ $invoice->month ?? '-' }}</td>
                    <td class="px-4 py-3 text-right">৳{{ number_format($invoice->amount + ($invoice->fine ?? 0)) }}</td>
                    <td class="px-4 py-3 text-right font-semibold text-red-600">৳{{ number_format(($invoice->amount + ($invoice->fine ?? 0)) - ($invoice->paid_amount ?? 0)) }}</td>
                    <td class="px-4 py-3 text-center">
                        @if($invoice->status === 'paid')
                        <span class="px-2 py-0.5 rounded text-xs bg-green-100 text-green-700">Paid</span>
                        @elseif($invoice->status === 'partial')
                        <span class="px-2 py-0.5 rounded text-xs bg-yellow-100 text-yellow-700">Partial</span>
                        @elseif($invoice->due_date < now())
                        <span class="px-2 py-0.5 rounded text-xs bg-red-100 text-red-700">Overdue</span>
                        @else
                        <span class="px-2 py-0.5 rounded text-xs bg-gray-100 text-gray-700">Unpaid</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-8 text-gray-500">No fee invoices found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
