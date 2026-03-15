@extends('layouts.teacher')
@section('title', 'Manage Questions')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Questions: {{ $exam->title ?? 'Online Exam' }}</h1>
        <a href="{{ route('teacher.online-exams.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <form method="POST" action="{{ route('teacher.online-exams.questions.store', $exam) }}" class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
        @csrf
        <h3 class="font-semibold text-lg">Add New Question</h3>
        <div><label class="form-label">Question *</label><textarea name="question" rows="2" required class="form-input">{{ old('question') }}</textarea></div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div><label class="form-label">Option A *</label><input type="text" name="option_a" value="{{ old('option_a') }}" required class="form-input"></div>
            <div><label class="form-label">Option B *</label><input type="text" name="option_b" value="{{ old('option_b') }}" required class="form-input"></div>
            <div><label class="form-label">Option C</label><input type="text" name="option_c" value="{{ old('option_c') }}" class="form-input"></div>
            <div><label class="form-label">Option D</label><input type="text" name="option_d" value="{{ old('option_d') }}" class="form-input"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="form-label">Correct Answer *</label>
                <select name="correct_answer" required class="form-select">
                    <option value="a">Option A</option>
                    <option value="b">Option B</option>
                    <option value="c">Option C</option>
                    <option value="d">Option D</option>
                </select>
            </div>
            <div><label class="form-label">Marks *</label><input type="number" name="marks" value="{{ old('marks', 1) }}" required min="1" class="form-input"></div>
        </div>
        <div class="flex justify-end"><button type="submit" class="btn-primary">Add Question</button></div>
    </form>
    @if($questions->count())
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="font-semibold text-lg mb-4">Existing Questions ({{ $questions->count() }})</h3>
        <div class="space-y-4">
            @foreach($questions as $i => $q)
            <div class="border rounded-lg p-4">
                <div class="flex justify-between items-start">
                    <p class="font-medium">{{ $i + 1 }}. {{ $q->question }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 mt-2 text-sm">
                    <div class="{{ $q->correct_answer === 'a' ? 'text-green-600 font-medium' : '' }}">A. {{ $q->option_a }}</div>
                    <div class="{{ $q->correct_answer === 'b' ? 'text-green-600 font-medium' : '' }}">B. {{ $q->option_b }}</div>
                    @if($q->option_c)<div class="{{ $q->correct_answer === 'c' ? 'text-green-600 font-medium' : '' }}">C. {{ $q->option_c }}</div>@endif
                    @if($q->option_d)<div class="{{ $q->correct_answer === 'd' ? 'text-green-600 font-medium' : '' }}">D. {{ $q->option_d }}</div>@endif
                </div>
                <p class="text-xs text-gray-500 mt-2">Marks: {{ $q->marks ?? 1 }} | Correct: {{ strtoupper($q->correct_answer) }}</p>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
