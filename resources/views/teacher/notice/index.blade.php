@extends('layouts.teacher')
@section('title', 'Notices')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Notices</h1>
    <div class="space-y-4">
        @forelse($notices as $notice)
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <div class="flex justify-between items-start">
                <div><h3 class="font-semibold text-gray-900">{{ $notice->title }}</h3><p class="text-xs text-gray-400">{{ $notice->published_at ? \Carbon\Carbon::parse($notice->published_at)->format('d/m/Y') : '' }}</p></div>
                <span class="px-2 py-0.5 rounded text-xs capitalize {{ $notice->target === 'teacher' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-700' }}">{{ $notice->target ?? 'All' }}</span>
            </div>
            <div class="mt-3 text-sm text-gray-600 leading-relaxed">{!! Str::limit(strip_tags($notice->content), 200) !!}</div>
            @if(strlen(strip_tags($notice->content)) > 200)<a href="{{ route('teacher.notices.show', $notice) }}" class="text-emerald-600 hover:underline text-sm mt-2 inline-block">Read more</a>@endif
            @if($notice->attachment)<a href="{{ asset('storage/'.$notice->attachment) }}" target="_blank" class="text-emerald-600 hover:underline text-sm ml-3">Attachment</a>@endif
        </div>
        @empty
        <div class="text-center py-12 text-gray-500">No notices available.</div>
        @endforelse
        @if(method_exists($notices, 'links'))<div>{{ $notices->links() }}</div>@endif
    </div>
</div>
@endsection
