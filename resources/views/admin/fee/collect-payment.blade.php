@extends('layouts.admin')
@section('title', 'Collect Payment')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Collect Payment</h1>
        <a href="{{ route('admin.fees.invoices') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-semibold mb-4">Invoice Details</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Invoice No:</span><span class="font-medium">{{ $invoice->invoice_number ?? '#'.$invoice->id }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Student:</span><span class="font-medium">{{ $invoice->student->full_name ?? 'N/A' }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Class:</span><span class="font-medium">{{ $invoice->student->class->name ?? 'N/A' }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Fee Category:</span><span class="font-medium">{{ $invoice->feeStructure->category->name ?? 'N/A' }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Amount:</span><span class="font-medium">৳{{ number_format($invoice->amount, 2) }}</span></div>
                @if($fine > 0)
                <div class="flex justify-between text-red-600"><span>Late Fine:</span><span class="font-medium">৳{{ number_format($fine, 2) }}</span></div>
                @endif
                <div class="flex justify-between border-t pt-2 text-base font-bold"><span>Total Due:</span><span>৳{{ number_format($invoice->amount + $fine, 2) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Due Date:</span><span class="font-medium {{ $invoice->due_date < now() ? 'text-red-600' : '' }}">{{ $invoice->due_date?->format('d/m/Y') }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Status:</span><span class="px-2 py-1 rounded-full text-xs {{ $invoice->status === 'paid' ? 'bg-green-100 text-green-700' : ($invoice->status === 'partial' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">{{ ucfirst($invoice->status) }}</span></div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-semibold mb-4">Payment Form</h3>
            <form method="POST" action="{{ route('admin.fees.invoices.pay', $invoice) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="form-label">Amount *</label>
                    <input type="number" name="amount" value="{{ $invoice->amount + $fine - ($invoice->paid_amount ?? 0) }}" required min="1" step="0.01" class="form-input">
                </div>
                <div>
                    <label class="form-label">Payment Method *</label>
                    <select name="payment_method" required class="form-select">
                        <option value="cash">Cash</option>
                        <option value="bank">Bank Transfer</option>
                        <option value="bkash">bKash</option>
                        <option value="nagad">Nagad</option>
                        <option value="rocket">Rocket</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Transaction ID</label>
                    <input type="text" name="transaction_id" class="form-input" placeholder="For digital payments">
                </div>
                <div>
                    <label class="form-label">Note</label>
                    <textarea name="note" rows="2" class="form-input" placeholder="Optional payment note"></textarea>
                </div>
                <button type="submit" class="btn-primary w-full">Collect Payment</button>
            </form>
        </div>
    </div>
</div>
@endsection
