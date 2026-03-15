@extends('layouts.admin')
@section('title', 'Payroll')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Payroll Management</h1>
        <a href="{{ route('admin.payroll.salary-grades') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Salary Grades</a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <input type="month" name="month" value="{{ request('month', date('Y-m')) }}" class="rounded-lg border-gray-300 text-sm">
            <select name="status" class="rounded-lg border-gray-300 text-sm"><option value="">All Status</option><option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option><option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option></select>
            <button class="bg-primary-600 text-white rounded-lg text-sm hover:bg-primary-700">Filter</button>
            <form method="POST" action="{{ route('admin.payroll.generate') }}" class="inline">@csrf<input type="hidden" name="month" value="{{ request('month', date('Y-m')) }}"><button class="w-full bg-green-600 text-white rounded-lg text-sm hover:bg-green-700 py-2">Generate Payroll</button></form>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 p-4 text-center"><p class="text-sm text-gray-500">Total Payable</p><p class="text-xl font-bold text-gray-900">৳{{ number_format($totalPayable ?? 0, 2) }}</p></div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 text-center"><p class="text-sm text-gray-500">Total Paid</p><p class="text-xl font-bold text-green-600">৳{{ number_format($totalPaid ?? 0, 2) }}</p></div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 text-center"><p class="text-sm text-gray-500">Pending</p><p class="text-xl font-bold text-yellow-600">৳{{ number_format($totalPending ?? 0, 2) }}</p></div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50"><tr><th class="text-left px-4 py-3">Employee</th><th class="text-left px-4 py-3 hidden md:table-cell">Designation</th><th class="text-left px-4 py-3 hidden lg:table-cell">Grade</th><th class="text-right px-4 py-3">Basic</th><th class="text-right px-4 py-3 hidden md:table-cell">Allowances</th><th class="text-right px-4 py-3 hidden lg:table-cell">Deductions</th><th class="text-right px-4 py-3">Net Pay</th><th class="text-center px-4 py-3">Status</th><th class="px-4 py-3">Actions</th></tr></thead>
                <tbody class="divide-y">
                    @forelse($payrolls ?? [] as $p)
                    <tr>
                        <td class="px-4 py-3"><div>{{ $p->teacher->user->name ?? '' }}</div><div class="text-xs text-gray-400">{{ $p->teacher->employee_id ?? '' }}</div></td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $p->teacher->designation ?? '' }}</td>
                        <td class="px-4 py-3 hidden lg:table-cell">{{ $p->teacher->salaryGrade->name ?? '' }}</td>
                        <td class="px-4 py-3 text-right">৳{{ number_format($p->basic_salary, 2) }}</td>
                        <td class="px-4 py-3 text-right hidden md:table-cell text-green-600">+৳{{ number_format($p->allowances, 2) }}</td>
                        <td class="px-4 py-3 text-right hidden lg:table-cell text-red-600">-৳{{ number_format($p->deductions, 2) }}</td>
                        <td class="px-4 py-3 text-right font-bold">৳{{ number_format($p->net_salary, 2) }}</td>
                        <td class="px-4 py-3 text-center"><span class="px-2 py-0.5 rounded text-xs font-medium {{ $p->status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">{{ ucfirst($p->status) }}</span></td>
                        <td class="px-4 py-3 flex gap-1">
                            @if($p->status === 'pending')<form method="POST" action="{{ route('admin.payroll.pay', $p) }}">@csrf <button class="text-green-600 hover:underline text-xs">Pay</button></form>@endif
                            <a href="{{ route('admin.payroll.payslip', $p) }}" class="text-primary-600 hover:underline text-xs">Payslip</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center py-8 text-gray-500">No payroll records. Generate payroll first.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
