@extends('layouts.admin')
@section('title', $notice->title)
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div><h1 class="text-2xl font-bold text-gray-900">{{ $notice->title }}</h1><p class="text-sm text-gray-500">{{ $notice->published_at ? \Carbon\Carbon::parse($notice->published_at)->format('d/m/Y') : '' }} &middot; Target: {{ ucfirst($notice->target ?? 'All') }}</p></div>
        <div class="flex gap-2"><a href="{{ route('admin.notices.edit', $notice) }}" class="border border-gray-300 px-3 py-2 rounded-lg text-sm hover:bg-gray-50">Edit</a></div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-6 prose max-w-none">{!! $notice->content !!}</div>
    @if($notice->attachment)<div class="bg-white rounded-xl border border-gray-200 p-6"><h3 class="font-semibold text-gray-900 mb-2">Attachment</h3><a href="{{ asset('storage/'.$notice->attachment) }}" target="_blank" class="text-primary-600 hover:underline">{{ basename($notice->attachment) }}</a></div>@endif
</div>
@endsection
