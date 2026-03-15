@extends('layouts.admin')
@section('title', 'Certificates')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Certificates</h1>
        <a href="{{ route('admin.certificates.create') }}" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-primary-700">+ Generate Certificate</a>
    </div>
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50"><tr><th class="text-left px-4 py-3">Student</th><th class="text-left px-4 py-3 hidden md:table-cell">Class</th><th class="text-left px-4 py-3">Type</th><th class="text-left px-4 py-3 hidden md:table-cell">Issued</th><th class="px-4 py-3">Actions</th></tr></thead>
                <tbody class="divide-y">
                    @forelse($certificates as $cert)
                    <tr>
                        <td class="px-4 py-3">{{ $cert->student->user->name ?? '' }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $cert->student->classRoom->name ?? '' }}</td>
                        <td class="px-4 py-3 capitalize">{{ str_replace('_', ' ', $cert->type) }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">{{ $cert->created_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 flex gap-2">
                            <a href="{{ route('admin.certificates.download', $cert) }}" class="text-primary-600 hover:underline text-xs">Download</a>
                            <form method="POST" action="{{ route('admin.certificates.destroy', $cert) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline text-xs">Delete</button></form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-8 text-gray-500">No certificates generated.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($certificates, 'links'))<div class="px-4 py-3 border-t">{{ $certificates->links() }}</div>@endif
    </div>
</div>
@endsection
