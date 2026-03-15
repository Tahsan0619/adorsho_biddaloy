@extends('layouts.admin')
@section('title', 'Salary Grades')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between"><h1 class="text-2xl font-bold text-gray-900">Salary Grades</h1></div>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">{{ isset($editGrade) ? 'Edit' : 'Add' }} Grade</h3>
            <form method="POST" action="{{ route('admin.payroll.salary-grades.store') }}">
                @csrf
                <div class="space-y-3">
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Grade Name" required class="w-full rounded-lg border-gray-300 text-sm">
                    <input type="number" name="basic_salary" value="{{ old('basic_salary') }}" placeholder="Basic Salary (৳)" step="0.01" required class="w-full rounded-lg border-gray-300 text-sm">
                    <input type="number" name="house_allowance" value="{{ old('house_allowance') }}" placeholder="House Allowance (৳)" step="0.01" class="w-full rounded-lg border-gray-300 text-sm">
                    <input type="number" name="medical_allowance" value="{{ old('medical_allowance') }}" placeholder="Medical Allowance (৳)" step="0.01" class="w-full rounded-lg border-gray-300 text-sm">
                    <input type="number" name="transport_allowance" value="{{ old('transport_allowance') }}" placeholder="Transport Allowance (৳)" step="0.01" class="w-full rounded-lg border-gray-300 text-sm">
                    <button class="w-full bg-primary-600 text-white rounded-lg py-2 text-sm hover:bg-primary-700">Add Grade</button>
                </div>
            </form>
        </div>
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50"><tr><th class="text-left px-3 py-2">Name</th><th class="text-right px-3 py-2">Basic</th><th class="text-right px-3 py-2 hidden md:table-cell">House Rent</th><th class="text-right px-3 py-2 hidden md:table-cell">Medical</th><th class="text-right px-3 py-2 hidden lg:table-cell">Transport</th><th class="text-right px-3 py-2 hidden lg:table-cell">PF</th><th class="text-right px-3 py-2">Gross</th><th class="px-3 py-2">Actions</th></tr></thead>
                    <tbody class="divide-y">
                        @foreach($grades as $g)
                        <tr>
                            <td class="px-3 py-2 font-semibold">{{ $g->name }}</td>
                            <td class="px-3 py-2 text-right">৳{{ number_format($g->basic_salary, 2) }}</td>
                            <td class="px-3 py-2 text-right hidden md:table-cell">৳{{ number_format($g->house_allowance, 2) }}</td>
                            <td class="px-3 py-2 text-right hidden md:table-cell">৳{{ number_format($g->medical_allowance, 2) }}</td>
                            <td class="px-3 py-2 text-right hidden lg:table-cell">৳{{ number_format($g->transport_allowance, 2) }}</td>
                            <td class="px-3 py-2 text-right hidden lg:table-cell">-</td>
                            <td class="px-3 py-2 text-right font-bold">৳{{ number_format($g->basic_salary + $g->house_allowance + $g->medical_allowance + $g->transport_allowance, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
