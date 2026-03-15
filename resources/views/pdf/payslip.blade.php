<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Payslip - {{ $payroll->teacher->user->name ?? '' }}</title>
<style>
body{font-family:'Times New Roman',serif;margin:0;padding:30px;font-size:12px}
.header{text-align:center;border-bottom:2px solid #333;padding-bottom:10px;margin-bottom:15px}
.header h1{font-size:18px;margin:0}
h2{text-align:center;font-size:14px;margin:10px 0}
.info{display:flex;justify-content:space-between;margin-bottom:15px}
.columns{display:flex;gap:20px;margin-bottom:15px}
.columns div{flex:1}
table{width:100%;border-collapse:collapse;margin-bottom:10px}
th,td{border:1px solid #333;padding:6px 8px}
th{background:#f3f4f6;text-align:left}
.total{font-weight:bold;font-size:14px;background:#e5e7eb}
.net{font-size:16px;text-align:center;margin:15px 0;padding:10px;border:2px solid #333}
.footer{display:flex;justify-content:space-between;margin-top:50px}
.footer div{text-align:center;border-top:1px solid #333;padding-top:5px;width:120px}
</style>
</head>
<body>
<div class="header">
    <h1>{{ $settings->school_name ?? 'School Name' }}</h1>
    <p>{{ $settings->address ?? '' }}</p>
</div>
<h2>SALARY PAYSLIP</h2>
<div class="info">
    <div><strong>Name:</strong> {{ $payroll->teacher->user->name ?? '' }}<br><strong>Employee ID:</strong> {{ $payroll->teacher->employee_id ?? '' }}<br><strong>Designation:</strong> {{ $payroll->teacher->designation ?? '' }}</div>
    <div><strong>Month:</strong> {{ \Carbon\Carbon::parse($payroll->month)->format('F Y') }}<br><strong>Grade:</strong> {{ $payroll->teacher->salaryGrade->name ?? '' }}<br><strong>Payment Date:</strong> {{ $payroll->paid_at ? \Carbon\Carbon::parse($payroll->paid_at)->format('d/m/Y') : 'Pending' }}</div>
</div>
<div class="columns">
    <div>
        <table><thead><tr><th colspan="2">Earnings</th></tr></thead>
        <tbody>
            <tr><td>Basic Salary</td><td style="text-align:right">৳{{ number_format($payroll->basic_salary, 2) }}</td></tr>
            <tr><td>House Rent</td><td style="text-align:right">৳{{ number_format($payroll->house_rent ?? 0, 2) }}</td></tr>
            <tr><td>Medical</td><td style="text-align:right">৳{{ number_format($payroll->medical ?? 0, 2) }}</td></tr>
            <tr><td>Transport</td><td style="text-align:right">৳{{ number_format($payroll->transport ?? 0, 2) }}</td></tr>
            <tr><td>Other Allowances</td><td style="text-align:right">৳{{ number_format($payroll->other_allowances ?? 0, 2) }}</td></tr>
            <tr class="total"><td>Total Earnings</td><td style="text-align:right">৳{{ number_format($payroll->basic_salary + ($payroll->house_rent ?? 0) + ($payroll->medical ?? 0) + ($payroll->transport ?? 0) + ($payroll->other_allowances ?? 0), 2) }}</td></tr>
        </tbody></table>
    </div>
    <div>
        <table><thead><tr><th colspan="2">Deductions</th></tr></thead>
        <tbody>
            <tr><td>Provident Fund</td><td style="text-align:right">৳{{ number_format($payroll->provident_fund ?? 0, 2) }}</td></tr>
            <tr><td>Tax</td><td style="text-align:right">৳{{ number_format($payroll->tax ?? 0, 2) }}</td></tr>
            <tr><td>Other Deductions</td><td style="text-align:right">৳{{ number_format($payroll->other_deductions ?? 0, 2) }}</td></tr>
            <tr class="total"><td>Total Deductions</td><td style="text-align:right">৳{{ number_format($payroll->deductions, 2) }}</td></tr>
        </tbody></table>
    </div>
</div>
<div class="net"><strong>Net Salary: ৳{{ number_format($payroll->net_salary, 2) }}</strong></div>
<div class="footer"><div>Prepared By</div><div>Accountant</div><div>Principal</div></div>
<p style="text-align:center;margin-top:30px;font-size:10px;color:#888">Computer-generated payslip. No signature required.</p>
</body>
</html>
