@extends('layouts.admin')
@section('title', 'Notices')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Notices</h1>
        <a href="{{ route('admin.notices.create') }}" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-700">+ Add Notice</a>
    </div>
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50"><tr><th class="text-left px-4 py-3">Title</th><th class="text-left px-4 py-3 hidden md:table-cell">Target</th><th class="text-left px-4 py-3 hidden lg:table-cell">Published</th><th class="text-center px-4 py-3">Status</th><th class="px-4 py-3">Actions</th></tr></thead>
                <tbody class="divide-y">
                    @forelse($notices as $n)
                    <tr>
                        <td class="px-4 py-3"><div class="font-semibold">{{ $n->title }}</div><div class="text-xs text-gray-400">{{ Str::limit(strip_tags($n->content), 60) }}</div></td>
                        <td class="px-4 py-3 hidden md:table-cell capitalize">{{ $n->target ?? 'All' }}</td>
                        <td class="px-4 py-3 hidden lg:table-cell">{{ $n->published_at ? \Carbon\Carbon::parse($n->published_at)->format('d/m/Y') : '-' }}</td>
                        <td class="px-4 py-3 text-center"><span class="px-2 py-0.5 rounded text-xs font-medium {{ $n->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">{{ $n->is_active ? 'Active' : 'Draft' }}</span></td>
                        <td class="px-4 py-3 flex gap-2">
                            <a href="{{ route('admin.notices.show', $n) }}" class="text-primary-600 hover:underline text-xs">View</a>
                            <a href="{{ route('admin.notices.edit', $n) }}" class="text-yellow-600 hover:underline text-xs">Edit</a>
                            <form method="POST" action="{{ route('admin.notices.destroy', $n) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline text-xs">Delete</button></form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-8 text-gray-500">No notices yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($notices, 'links'))<div class="px-4 py-3 border-t">{{ $notices->links() }}</div>@endif
    </div>
</div>
@endsection
