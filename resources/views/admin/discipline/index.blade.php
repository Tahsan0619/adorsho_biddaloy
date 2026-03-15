@extends('layouts.admin')
@section('title', 'Discipline Records')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Discipline Records</h1>
        <a href="{{ route('admin.discipline.create') }}" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-700">+ Add Record</a>
    </div>
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50"><tr><th class="text-left px-4 py-3">Student</th><th class="text-left px-4 py-3 hidden md:table-cell">Class</th><th class="text-left px-4 py-3">Type</th><th class="text-left px-4 py-3 hidden md:table-cell">Title</th><th class="text-left px-4 py-3 hidden lg:table-cell">Date</th><th class="text-center px-4 py-3">Action Taken</th><th class="px-4 py-3">Actions</th></tr></thead>
                <tbody class="divide-y">
                    @forelse($records as $r)
                    <tr>
                        <td class="px-4 py-3">{{ $r->student->user->name ?? '' }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $r->student->classRoom->name ?? '' }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-0.5 rounded text-xs font-medium {{ $r->type === 'positive' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ ucfirst($r->type) }}</span></td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $r->title }}</td>
                        <td class="px-4 py-3 hidden lg:table-cell">{{ \Carbon\Carbon::parse($r->date)->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-center">{{ $r->action_taken ?? '-' }}</td>
                        <td class="px-4 py-3 flex gap-2">
                            <a href="{{ route('admin.discipline.show', $r) }}" class="text-primary-600 hover:underline text-xs">View</a>
                            <form method="POST" action="{{ route('admin.discipline.destroy', $r) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline text-xs">Delete</button></form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-8 text-gray-500">No records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($records, 'links'))<div class="px-4 py-3 border-t">{{ $records->links() }}</div>@endif
    </div>
</div>
@endsection
