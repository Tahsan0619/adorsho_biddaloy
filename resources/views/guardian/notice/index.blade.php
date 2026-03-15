@extends('layouts.guardian')
@section('title', 'Notices')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Notices</h1>
    <div class="space-y-4">
        @forelse($notices ?? [] as $notice)
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                <div>
                    <h3 class="font-semibold text-gray-900">{{ $notice->title }}</h3>
                    <p class="text-xs text-gray-500 mt-1">{{ $notice->created_at->format('d/m/Y') }} &bull; {{ ucfirst($notice->type ?? 'general') }}</p>
                </div>
                @if($notice->is_important)<span class="shrink-0 px-2 py-0.5 rounded text-xs bg-red-100 text-red-700">Important</span>@endif
            </div>
            <p class="text-sm text-gray-600 mt-3">{{ Str::limit(strip_tags($notice->content), 200) }}</p>
            @if($notice->attachment)
            <a href="{{ asset('storage/' . $notice->attachment) }}" target="_blank" class="text-blue-600 hover:underline text-sm mt-2 inline-block">Download Attachment</a>
            @endif
        </div>
        @empty
        <div class="text-center py-12 text-gray-500">No notices posted.</div>
        @endforelse
    </div>
    @if(method_exists($notices ?? collect(), 'links'))
    <div>{{ $notices->links() }}</div>
    @endif
</div>
@endsection
