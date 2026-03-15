@extends('layouts.public')
@section('title', 'Notices')
@section('content')
<section class="bg-blue-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold">Notices</h1>
        <p class="text-blue-200 mt-2">Stay updated with the latest announcements</p>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="space-y-4">
            @forelse($notices ?? [] as $notice)
            <div class="bg-white rounded-xl border hover:shadow-md transition p-6">
                <div class="flex flex-col sm:flex-row sm:items-start gap-4">
                    <div class="shrink-0 w-14 h-14 rounded-lg bg-blue-100 flex flex-col items-center justify-center">
                        <span class="text-lg font-bold text-blue-900 leading-none">{{ $notice->created_at->format('d') }}</span>
                        <span class="text-xs text-blue-600">{{ $notice->created_at->format('M') }}</span>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center gap-2">
                            <h3 class="font-semibold text-gray-900">{{ $notice->title }}</h3>
                            @if($notice->is_important)<span class="px-2 py-0.5 rounded text-xs bg-red-100 text-red-700">Important</span>@endif
                        </div>
                        <p class="text-sm text-gray-500 mt-2">{{ Str::limit(strip_tags($notice->content), 200) }}</p>
                        <div class="flex items-center gap-4 mt-3">
                            <a href="{{ route('public.notice.show', $notice) }}" class="text-blue-600 hover:underline text-sm">Read More &rarr;</a>
                            @if($notice->attachment)
                            <a href="{{ asset('storage/' . $notice->attachment) }}" target="_blank" class="text-gray-500 hover:text-gray-700 text-sm">
                                <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                Attachment
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-12 text-gray-500">No notices published yet.</div>
            @endforelse
        </div>
        @if(method_exists($notices ?? collect(), 'links'))
        <div class="mt-8">{{ $notices->links() }}</div>
        @endif
    </div>
</section>
@endsection
