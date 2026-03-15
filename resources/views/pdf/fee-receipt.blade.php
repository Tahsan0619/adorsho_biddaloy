<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Fee Receipt - {{ $invoice->invoice_number }}</title>
<style>
body{font-family:'Times New Roman',serif;margin:0;padding:30px;font-size:12px}
.header{text-align:center;border-bottom:2px solid #333;padding-bottom:10px;margin-bottom:15px}
.header h1{font-size:18px;margin:0}
.header p{margin:2px 0;color:#555}
h2{text-align:center;font-size:14px;margin:10px 0}
.info{display:flex;justify-content:space-between;margin-bottom:15px;font-size:12px}
table{width:100%;border-collapse:collapse;margin-bottom:15px}
th,td{border:1px solid #333;padding:6px 8px}
th{background:#f3f4f6;text-align:left}
.total{font-weight:bold;font-size:14px}
.footer{display:flex;justify-content:space-between;margin-top:50px}
.footer div{text-align:center;border-top:1px solid #333;padding-top:5px;width:120px}
.stamp{text-align:center;margin-top:20px;color:green;font-size:20px;font-weight:bold;border:3px solid green;display:inline-block;padding:5px 15px;transform:rotate(-5deg)}
</style>
</head>
<body>
<div class="header">
    <h1>{{ $settings->school_name ?? 'School Name' }}</h1>
    <p>{{ $settings->address ?? '' }}</p>
    <p>Phone: {{ $settings->phone ?? '' }}</p>
</div>
<h2>FEE RECEIPT</h2>
<div class="info">
    <div><strong>Invoice:</strong> {{ $invoice->invoice_number }}<br><strong>Student:</strong> {{ $invoice->student->user->name ?? '' }}<br><strong>Class:</strong> {{ $invoice->student->classRoom->name ?? '' }} - {{ $invoice->student->section->name ?? '' }}<br><strong>Roll:</strong> {{ $invoice->student->roll_number ?? '' }}</div>
    <div><strong>Date:</strong> {{ now()->format('d/m/Y') }}<br><strong>Guardian:</strong> {{ $invoice->student->guardian->user->name ?? '' }}<br><strong>Phone:</strong> {{ $invoice->student->guardian->user->phone ?? '' }}</div>
</div>
<table>
    <thead><tr><th>Description</th><th style="text-align:right">Amount (৳)</th></tr></thead>
    <tbody>
        <tr><td>{{ $invoice->feeStructure->feeCategory->name ?? 'Fee' }}</td><td style="text-align:right">{{ number_format($invoice->amount, 2) }}</td></tr>
        @if($invoice->fine_amount > 0)<tr><td>Late Fine</td><td style="text-align:right">{{ number_format($invoice->fine_amount, 2) }}</td></tr>@endif
        @if(($invoice->discount ?? 0) > 0)<tr><td>Discount</td><td style="text-align:right">-{{ number_format($invoice->discount, 2) }}</td></tr>@endif
    </tbody>
    <tfoot><tr class="total"><td>Total</td><td style="text-align:right">৳{{ number_format($invoice->amount + $invoice->fine_amount - ($invoice->discount ?? 0), 2) }}</td></tr><tr class="total"><td>Paid</td><td style="text-align:right">৳{{ number_format($invoice->paid_amount, 2) }}</td></tr><tr class="total"><td>Balance</td><td style="text-align:right">৳{{ number_format($invoice->amount + $invoice->fine_amount - ($invoice->discount ?? 0) - $invoice->paid_amount, 2) }}</td></tr></tfoot>
</table>
@if($invoice->status === 'paid')<div style="text-align:center"><span class="stamp">PAID</span></div>@endif
<div class="footer"><div>Received By</div><div>Accountant</div><div>Principal</div></div>
<p style="text-align:center;margin-top:30px;font-size:10px;color:#888">This is a computer-generated receipt.</p>
</body>
</html>
