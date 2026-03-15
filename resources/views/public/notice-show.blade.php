@extends('layouts.public')
@section('title', $notice->title)
@section('content')
<section class="bg-blue-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('public.notices') }}" class="text-blue-200 hover:text-white text-sm">&larr; Back to Notices</a>
        <h1 class="text-4xl font-bold mt-2">{{ $notice->title }}</h1>
        <p class="text-blue-200 mt-2">{{ $notice->created_at->format('d M, Y') }}</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl border p-8">
            <div class="prose max-w-none text-gray-700">{!! $notice->content !!}</div>
            @if($notice->attachment)
            <div class="mt-6 p-4 bg-gray-50 rounded-lg border">
                <a href="{{ asset('storage/' . $notice->attachment) }}" target="_blank" class="text-blue-600 hover:underline flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Download Attachment
                </a>
            </div>
            @endif
        </div>
    </div>
</section>
@endsection
