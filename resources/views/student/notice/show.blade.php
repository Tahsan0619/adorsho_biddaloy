@extends('layouts.student')
@section('title', $notice->title)
@section('content')
<div class="space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('student.notices.index') }}" class="text-gray-500 hover:text-gray-700"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></a>
        <h1 class="text-2xl font-bold text-gray-900">{{ $notice->title }}</h1>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <div class="flex flex-wrap gap-3 text-sm text-gray-500 mb-4">
            <span>{{ $notice->created_at->format('d/m/Y h:i A') }}</span>
            <span>Type: <strong class="text-gray-700">{{ ucfirst($notice->type ?? 'general') }}</strong></span>
            @if($notice->is_important)<span class="px-2 py-0.5 rounded text-xs bg-red-100 text-red-700">Important</span>@endif
        </div>
        <div class="prose max-w-none text-gray-700">{!! $notice->content !!}</div>
        @if($notice->attachment)
        <div class="mt-6 p-4 bg-gray-50 rounded-lg">
            <a href="{{ asset('storage/' . $notice->attachment) }}" target="_blank" class="text-blue-600 hover:underline text-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Download Attachment
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
