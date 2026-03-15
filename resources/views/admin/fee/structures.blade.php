@extends('layouts.admin')
@section('title', 'Fee Structures')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Fee Structures</h1>
        <button onclick="document.getElementById('addModal').classList.toggle('hidden')" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-700">+ Add Structure</button>
    </div>

    <div id="addModal" class="hidden bg-white rounded-xl border border-gray-200 p-6">
        <form method="POST" action="{{ route('admin.fees.structures.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @csrf
            <select name="fee_category_id" required class="rounded-lg border-gray-300 text-sm"><option value="">Fee Category</option>@foreach($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach</select>
            <select name="class_id" required class="rounded-lg border-gray-300 text-sm"><option value="">Class</option>@foreach($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select>
            <select name="academic_year_id" required class="rounded-lg border-gray-300 text-sm"><option value="">Academic Year</option>@foreach($academicYears as $ay)<option value="{{ $ay->id }}">{{ $ay->title }}</option>@endforeach</select>
            <input type="number" name="amount" required placeholder="Amount (৳)" step="0.01" class="rounded-lg border-gray-300 text-sm">
            <select name="frequency" required class="rounded-lg border-gray-300 text-sm"><option value="monthly">Monthly</option><option value="quarterly">Quarterly</option><option value="half_yearly">Half Yearly</option><option value="yearly">Yearly</option><option value="one_time">One Time</option></select>
            <input type="number" name="fine_per_day" placeholder="Fine/Day (৳)" step="0.01" class="rounded-lg border-gray-300 text-sm">
            <input type="date" name="due_date" class="rounded-lg border-gray-300 text-sm">
            <button type="submit" class="bg-primary-600 text-white rounded-lg text-sm hover:bg-primary-700">Save</button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50"><tr><th class="text-left px-4 py-3">Category</th><th class="text-left px-4 py-3">Class</th><th class="text-left px-4 py-3 hidden md:table-cell">Year</th><th class="text-right px-4 py-3">Amount (৳)</th><th class="text-left px-4 py-3 hidden lg:table-cell">Frequency</th><th class="text-right px-4 py-3 hidden lg:table-cell">Fine/Day</th></tr></thead>
                <tbody class="divide-y">
                    @forelse($structures as $s)
                    <tr>
                        <td class="px-4 py-3">{{ $s->feeCategory->name ?? '' }}</td>
                        <td class="px-4 py-3">{{ $s->classRoom->name ?? '' }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $s->academicYear->title ?? '' }}</td>
                        <td class="px-4 py-3 text-right font-semibold">৳{{ number_format($s->amount, 2) }}</td>
                        <td class="px-4 py-3 hidden lg:table-cell capitalize">{{ str_replace('_', ' ', $s->frequency) }}</td>
                        <td class="px-4 py-3 text-right hidden lg:table-cell">৳{{ number_format($s->fine_per_day, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-8 text-gray-500">No fee structures yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
