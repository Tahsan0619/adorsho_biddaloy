@extends('layouts.admin')
@section('title', 'Invoice #' . $invoice->invoice_number)
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div><h1 class="text-2xl font-bold text-gray-900">Invoice #{{ $invoice->invoice_number }}</h1><p class="text-sm text-gray-500">Generated: {{ $invoice->created_at->format('d/m/Y') }}</p></div>
        <div class="flex gap-2">
            <a href="{{ route('admin.fees.invoices') }}" class="border border-gray-300 px-3 py-2 rounded-lg text-sm hover:bg-gray-50">Back to Invoices</a>
            @if($invoice->status !== 'paid')<button onclick="document.getElementById('paymentModal').classList.remove('hidden')" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700">Record Payment</button>@endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><p class="text-gray-500">Student</p><p class="font-semibold">{{ $invoice->student->user->name ?? '' }}</p></div>
                    <div><p class="text-gray-500">Class / Section</p><p class="font-semibold">{{ $invoice->student->classRoom->name ?? '' }} - {{ $invoice->student->section->name ?? '' }}</p></div>
                    <div><p class="text-gray-500">Roll Number</p><p class="font-semibold">{{ $invoice->student->roll_number ?? '' }}</p></div>
                    <div><p class="text-gray-500">Guardian</p><p class="font-semibold">{{ $invoice->student->guardian->user->name ?? '' }}</p></div>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="font-semibold text-gray-900 mb-3">Fee Details</h3>
                <table class="w-full text-sm">
                    <tbody class="divide-y">
                        <tr><td class="py-2 text-gray-500">Category</td><td class="py-2 text-right font-semibold">{{ $invoice->feeStructure->feeCategory->name ?? '' }}</td></tr>
                        <tr><td class="py-2 text-gray-500">Amount</td><td class="py-2 text-right font-semibold">৳{{ number_format($invoice->amount, 2) }}</td></tr>
                        <tr><td class="py-2 text-gray-500">Fine</td><td class="py-2 text-right text-red-600">৳{{ number_format($invoice->fine_amount, 2) }}</td></tr>
                        <tr><td class="py-2 text-gray-500">Discount</td><td class="py-2 text-right text-green-600">-৳{{ number_format($invoice->discount ?? 0, 2) }}</td></tr>
                        <tr class="font-bold text-base"><td class="py-2">Total Due</td><td class="py-2 text-right">৳{{ number_format($invoice->amount + $invoice->fine_amount - ($invoice->discount ?? 0), 2) }}</td></tr>
                        <tr><td class="py-2 text-gray-500">Paid</td><td class="py-2 text-right text-green-600 font-semibold">৳{{ number_format($invoice->paid_amount, 2) }}</td></tr>
                        <tr class="font-bold"><td class="py-2">Balance</td><td class="py-2 text-right text-red-600">৳{{ number_format($invoice->amount + $invoice->fine_amount - ($invoice->discount ?? 0) - $invoice->paid_amount, 2) }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 p-6 text-center">
                <p class="text-sm text-gray-500 mb-1">Status</p>
                <span class="px-4 py-2 rounded-full text-sm font-bold {{ $invoice->status === 'paid' ? 'bg-green-100 text-green-700' : ($invoice->status === 'overdue' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">{{ strtoupper($invoice->status) }}</span>
                @if($invoice->due_date)<p class="text-xs text-gray-400 mt-2">Due: {{ \Carbon\Carbon::parse($invoice->due_date)->format('d/m/Y') }}</p>@endif
            </div>
            <div class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="font-semibold text-gray-900 mb-3">Payment History</h3>
                @forelse($invoice->payments as $payment)
                <div class="border-b last:border-0 pb-2 mb-2 text-sm">
                    <div class="flex justify-between"><span class="text-green-600 font-semibold">৳{{ number_format($payment->amount, 2) }}</span><span class="text-gray-400">{{ $payment->created_at->format('d/m/Y') }}</span></div>
                    <p class="text-xs text-gray-500">{{ ucfirst($payment->method) }} {{ $payment->transaction_id ? '- '.$payment->transaction_id : '' }}</p>
                </div>
                @empty
                <p class="text-sm text-gray-400">No payments yet.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div id="paymentModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl p-6 w-full max-w-md">
            <h3 class="font-semibold text-gray-900 mb-4">Record Payment</h3>
            <form method="POST" action="{{ route('admin.fees.invoices.pay', $invoice) }}" class="space-y-3">
                @csrf
                <input type="number" name="amount" required placeholder="Amount (৳)" step="0.01" max="{{ $invoice->amount + $invoice->fine_amount - ($invoice->discount ?? 0) - $invoice->paid_amount }}" class="w-full rounded-lg border-gray-300 text-sm">
                <select name="method" required class="w-full rounded-lg border-gray-300 text-sm"><option value="cash">Cash</option><option value="bank">Bank Transfer</option><option value="mobile_banking">Mobile Banking</option><option value="cheque">Cheque</option></select>
                <input type="text" name="transaction_id" placeholder="Transaction ID (optional)" class="w-full rounded-lg border-gray-300 text-sm">
                <textarea name="note" placeholder="Note (optional)" rows="2" class="w-full rounded-lg border-gray-300 text-sm"></textarea>
                <div class="flex gap-2 justify-end">
                    <button type="button" onclick="document.getElementById('paymentModal').classList.add('hidden')" class="border border-gray-300 px-4 py-2 rounded-lg text-sm">Cancel</button>
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-700">Save Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
