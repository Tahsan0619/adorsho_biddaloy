@extends('layouts.guardian')
@section('title', 'Notice Details')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">{{ $notice->title ?? 'Notice' }}</h1>
        <a href="{{ route('guardian.notices.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
        <div class="flex items-center gap-4 text-sm text-gray-500">
            <span>Published: {{ $notice->published_at?->format('d/m/Y') ?? $notice->created_at?->format('d/m/Y') }}</span>
            @if($notice->category)
                <span class="px-2 py-1 bg-purple-100 text-purple-700 rounded-full text-xs">{{ $notice->category }}</span>
            @endif
        </div>
        <div class="prose prose-sm max-w-none text-gray-700">
            {!! nl2br(e($notice->content ?? $notice->description ?? 'No content available.')) !!}
        </div>
        @if($notice->attachment)
        <div class="pt-4 border-t">
            <a href="{{ asset('storage/'.$notice->attachment) }}" target="_blank" class="inline-flex items-center gap-2 text-purple-600 hover:underline">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Download Attachment
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
