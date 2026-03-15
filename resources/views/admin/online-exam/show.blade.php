@extends('layouts.admin')
@section('title', $onlineExam->title)
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div><h1 class="text-2xl font-bold text-gray-900">{{ $onlineExam->title }}</h1><p class="text-sm text-gray-500">{{ $onlineExam->subject->name ?? '' }} &middot; {{ $onlineExam->classRoom->name ?? '' }} &middot; {{ $onlineExam->duration_minutes }} min</p></div>
        <a href="{{ route('admin.online-exams.edit', $onlineExam) }}" class="border border-gray-300 px-3 py-2 rounded-lg text-sm hover:bg-gray-50">Edit</a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="font-semibold text-gray-900 mb-4">Add Question</h3>
        <form method="POST" action="{{ route('admin.online-exams.questions.store', $onlineExam) }}" class="space-y-3">
            @csrf
            <textarea name="question" required placeholder="Question text" rows="2" class="w-full rounded-lg border-gray-300 text-sm"></textarea>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <input type="text" name="option_a" required placeholder="Option A" class="rounded-lg border-gray-300 text-sm">
                <input type="text" name="option_b" required placeholder="Option B" class="rounded-lg border-gray-300 text-sm">
                <input type="text" name="option_c" placeholder="Option C" class="rounded-lg border-gray-300 text-sm">
                <input type="text" name="option_d" placeholder="Option D" class="rounded-lg border-gray-300 text-sm">
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                <select name="correct_answer" required class="rounded-lg border-gray-300 text-sm"><option value="">Correct Answer</option><option value="a">A</option><option value="b">B</option><option value="c">C</option><option value="d">D</option></select>
                <input type="number" name="marks" value="1" min="0.5" step="0.5" required placeholder="Marks" class="rounded-lg border-gray-300 text-sm">
                <button class="bg-primary-600 text-white rounded-lg text-sm hover:bg-primary-700">Add Question</button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-6 py-4 border-b"><h3 class="font-semibold text-gray-900">Questions ({{ $onlineExam->questions->count() }})</h3></div>
        <div class="divide-y">
            @foreach($onlineExam->questions as $i => $q)
            <div class="px-6 py-4">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <p class="font-medium text-gray-900">{{ $i + 1 }}. {{ $q->question }}</p>
                        <div class="grid grid-cols-2 gap-2 mt-2 text-sm">
                            <span class="{{ $q->correct_answer === 'a' ? 'text-green-600 font-bold' : 'text-gray-600' }}">A) {{ $q->option_a }}</span>
                            <span class="{{ $q->correct_answer === 'b' ? 'text-green-600 font-bold' : 'text-gray-600' }}">B) {{ $q->option_b }}</span>
                            @if($q->option_c)<span class="{{ $q->correct_answer === 'c' ? 'text-green-600 font-bold' : 'text-gray-600' }}">C) {{ $q->option_c }}</span>@endif
                            @if($q->option_d)<span class="{{ $q->correct_answer === 'd' ? 'text-green-600 font-bold' : 'text-gray-600' }}">D) {{ $q->option_d }}</span>@endif
                        </div>
                        <p class="text-xs text-gray-400 mt-1">Marks: {{ $q->marks }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.online-exams.questions.destroy', $q) }}" onsubmit="return confirm('Delete?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline text-xs">Delete</button></form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
