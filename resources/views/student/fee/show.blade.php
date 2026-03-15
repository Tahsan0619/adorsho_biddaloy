@extends('layouts.student')
@section('title', 'Invoice Details')
@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('student.fees.index') }}" class="text-gray-500 hover:text-gray-700"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></a>
        <h1 class="text-2xl font-bold text-gray-900">Invoice #{{ $invoice->invoice_number }}</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border p-6">
                <h2 class="font-semibold mb-4 border-b pb-2">Invoice Details</h2>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><p class="text-gray-500">Fee Type</p><p class="font-medium">{{ $invoice->feeCategory->name ?? '' }}</p></div>
                    <div><p class="text-gray-500">Month</p><p class="font-medium">{{ $invoice->month ?? '-' }}</p></div>
                    <div><p class="text-gray-500">Issue Date</p><p class="font-medium">{{ $invoice->created_at->format('d/m/Y') }}</p></div>
                    <div><p class="text-gray-500">Due Date</p><p class="font-medium {{ $invoice->due_date < now() && $invoice->status !== 'paid' ? 'text-red-600' : '' }}">{{ $invoice->due_date->format('d/m/Y') }}</p></div>
                    <div><p class="text-gray-500">Amount</p><p class="font-medium">৳{{ number_format($invoice->amount) }}</p></div>
                    <div><p class="text-gray-500">Fine</p><p class="font-medium text-red-600">৳{{ number_format($invoice->fine ?? 0) }}</p></div>
                    <div><p class="text-gray-500">Discount</p><p class="font-medium text-green-600">৳{{ number_format($invoice->discount ?? 0) }}</p></div>
                    <div><p class="text-gray-500">Total Payable</p><p class="font-bold text-lg">৳{{ number_format($invoice->amount + ($invoice->fine ?? 0) - ($invoice->discount ?? 0)) }}</p></div>
                </div>
            </div>

            @if($invoice->payments && $invoice->payments->count())
            <div class="bg-white rounded-xl border p-6">
                <h2 class="font-semibold mb-4 border-b pb-2">Payment History</h2>
                <table class="w-full text-sm">
                    <thead class="bg-gray-50"><tr><th class="text-left px-3 py-2">Date</th><th class="text-left px-3 py-2">Method</th><th class="text-right px-3 py-2">Amount</th><th class="text-left px-3 py-2">Ref</th></tr></thead>
                    <tbody class="divide-y">
                        @foreach($invoice->payments as $payment)
                        <tr>
                            <td class="px-3 py-2">{{ $payment->paid_at->format('d/m/Y') }}</td>
                            <td class="px-3 py-2 capitalize">{{ $payment->method }}</td>
                            <td class="px-3 py-2 text-right font-semibold text-green-600">৳{{ number_format($payment->amount) }}</td>
                            <td class="px-3 py-2 text-xs text-gray-500">{{ $payment->transaction_id ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>

        <div class="space-y-4">
            <div class="bg-white rounded-xl border p-6 text-center">
                <p class="text-sm text-gray-500 mb-2">Status</p>
                @if($invoice->status === 'paid')
                <span class="inline-block px-4 py-2 rounded-full bg-green-100 text-green-700 font-bold text-lg">PAID</span>
                @elseif($invoice->status === 'partial')
                <span class="inline-block px-4 py-2 rounded-full bg-yellow-100 text-yellow-700 font-bold text-lg">PARTIAL</span>
                @else
                <span class="inline-block px-4 py-2 rounded-full bg-red-100 text-red-700 font-bold text-lg">UNPAID</span>
                @endif
                <p class="mt-3 text-sm text-gray-500">Paid: <span class="font-semibold text-gray-900">৳{{ number_format($invoice->paid_amount ?? 0) }}</span></p>
                <p class="text-sm text-gray-500">Due: <span class="font-semibold text-red-600">৳{{ number_format(($invoice->amount + ($invoice->fine ?? 0) - ($invoice->discount ?? 0)) - ($invoice->paid_amount ?? 0)) }}</span></p>
            </div>
            @if($invoice->status === 'paid')
            <a href="{{ route('student.fees.receipt', $invoice) }}" class="w-full inline-flex justify-center items-center gap-2 bg-green-600 text-white px-4 py-2.5 rounded-lg hover:bg-green-700 text-sm font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Download Receipt
            </a>
            @endif
        </div>
    </div>
</div>
@endsection
