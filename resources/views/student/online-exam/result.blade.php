@extends('layouts.student')
@section('title', 'Online Exam Result')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Result: {{ $exam->title ?? 'Online Exam' }}</h1>
        <a href="{{ route('student.online-exams.index') }}" class="border border-gray-300 px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Back</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl border p-4 text-center">
            <p class="text-gray-500 text-sm">Score</p>
            <p class="text-3xl font-bold {{ ($attempt->score ?? 0) >= 40 ? 'text-green-600' : 'text-red-600' }}">{{ number_format($attempt->score ?? 0, 1) }}%</p>
        </div>
        <div class="bg-white rounded-xl border p-4 text-center">
            <p class="text-gray-500 text-sm">Correct Answers</p>
            <p class="text-2xl font-bold text-green-600">{{ $attempt->correct_answers ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-xl border p-4 text-center">
            <p class="text-gray-500 text-sm">Wrong Answers</p>
            <p class="text-2xl font-bold text-red-600">{{ $attempt->wrong_answers ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-xl border p-4 text-center">
            <p class="text-gray-500 text-sm">Result</p>
            <p class="text-2xl font-bold {{ ($attempt->score ?? 0) >= 40 ? 'text-green-600' : 'text-red-600' }}">{{ ($attempt->score ?? 0) >= 40 ? 'Passed' : 'Failed' }}</p>
        </div>
    </div>
    @if($questions && $questions->count())
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="text-lg font-semibold mb-4">Question Review</h3>
        <div class="space-y-6">
            @foreach($questions as $i => $q)
            <div class="border rounded-lg p-4 {{ ($attempt->answers[$q->id] ?? null) === $q->correct_answer ? 'border-green-200 bg-green-50' : 'border-red-200 bg-red-50' }}">
                <p class="font-medium mb-2">{{ $i + 1 }}. {{ $q->question }}</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm">
                    @foreach(['a','b','c','d'] as $opt)
                        @if(isset($q->{'option_'.$opt}) || isset($q->options[$opt]))
                        <div class="flex items-center gap-2 p-2 rounded {{ $q->correct_answer === $opt ? 'bg-green-100 text-green-700 font-medium' : '' }} {{ ($attempt->answers[$q->id] ?? null) === $opt && $opt !== $q->correct_answer ? 'bg-red-100 text-red-700' : '' }}">
                            <span class="uppercase font-mono">{{ $opt }}.</span>
                            {{ $q->{'option_'.$opt} ?? ($q->options[$opt] ?? '') }}
                            @if($q->correct_answer === $opt) ✓ @endif
                            @if(($attempt->answers[$q->id] ?? null) === $opt && $opt !== $q->correct_answer) ✗ @endif
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
