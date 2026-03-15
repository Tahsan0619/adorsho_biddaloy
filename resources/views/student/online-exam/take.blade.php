@extends('layouts.student')
@section('title', 'Exam: ' . $exam->title)
@section('content')
<div class="space-y-6" x-data="onlineExam()" x-init="startTimer()">
    {{-- Timer Bar --}}
    <div class="sticky top-0 z-30 bg-white border-b shadow-sm -mx-4 sm:-mx-6 lg:-mx-8 px-4 sm:px-6 lg:px-8 py-3">
        <div class="flex items-center justify-between max-w-4xl mx-auto">
            <h1 class="font-semibold text-gray-900 text-sm sm:text-base">{{ $exam->title }}</h1>
            <div class="flex items-center gap-4">
                <div class="text-center">
                    <p class="text-xs text-gray-500">Time Left</p>
                    <p class="font-mono text-lg font-bold" :class="timeLeft <= 300 ? 'text-red-600 animate-pulse' : 'text-blue-600'" x-text="formatTime(timeLeft)">--:--</p>
                </div>
                <div class="text-center hidden sm:block">
                    <p class="text-xs text-gray-500">Answered</p>
                    <p class="font-bold text-gray-900" x-text="answeredCount + '/{{ count($questions) }}'">0/{{ count($questions) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto">
        <form action="{{ route('student.online-exams.submit', $exam) }}" method="POST" id="examForm">
            @csrf
            <input type="hidden" name="attempt_id" value="{{ $attempt->id }}">

            {{-- Question Navigation --}}
            <div class="bg-white rounded-xl border p-4 mb-6">
                <p class="text-xs text-gray-500 mb-2">Question Navigator</p>
                <div class="flex flex-wrap gap-2">
                    @foreach($questions as $index => $question)
                    <button type="button" @click="goToQuestion({{ $index }})"
                        class="w-8 h-8 rounded text-xs font-semibold border transition-colors"
                        :class="answers[{{ $question->id }}] ? 'bg-green-500 text-white border-green-500' : (currentQuestion === {{ $index }} ? 'bg-blue-500 text-white border-blue-500' : 'bg-white text-gray-700 border-gray-300 hover:border-blue-300')">
                        {{ $index + 1 }}
                    </button>
                    @endforeach
                </div>
            </div>

            {{-- Questions --}}
            @foreach($questions as $index => $question)
            <div x-show="currentQuestion === {{ $index }}" class="bg-white rounded-xl border p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm text-gray-500">Question {{ $index + 1 }} of {{ count($questions) }}</span>
                    <span class="text-sm text-gray-500">Marks: {{ $question->marks }}</span>
                </div>
                <p class="text-gray-900 font-medium mb-6">{{ $question->question }}</p>
                <div class="space-y-3">
                    @foreach(['a' => $question->option_a, 'b' => $question->option_b, 'c' => $question->option_c, 'd' => $question->option_d] as $key => $option)
                    @if($option)
                    <label class="flex items-center gap-3 p-3 rounded-lg border cursor-pointer transition-colors"
                           :class="answers[{{ $question->id }}] === '{{ $key }}' ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:bg-gray-50'">
                        <input type="radio" name="answers[{{ $question->id }}]" value="{{ $key }}"
                               x-model="answers[{{ $question->id }}]"
                               class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                        <span class="text-sm">{{ $option }}</span>
                    </label>
                    @endif
                    @endforeach
                </div>
            </div>
            @endforeach

            {{-- Navigation Buttons --}}
            <div class="flex items-center justify-between">
                <button type="button" @click="prevQuestion()" x-show="currentQuestion > 0" class="bg-gray-200 text-gray-700 px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-gray-300">Previous</button>
                <div x-show="currentQuestion === 0"></div>
                <div class="flex gap-3">
                    <button type="button" @click="nextQuestion()" x-show="currentQuestion < {{ count($questions) - 1 }}" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-blue-700">Next</button>
                    <button type="submit" class="bg-green-600 text-white px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-green-700"
                            onclick="return confirm('Are you sure you want to submit? You cannot change your answers after submission.')">Submit Exam</button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function onlineExam() {
    const durationSeconds = {{ ($exam->duration ?? 60) * 60 }};
    const startedAt = new Date('{{ $attempt->started_at ?? now() }}').getTime();
    const now = Date.now();
    const elapsed = Math.floor((now - startedAt) / 1000);
    return {
        currentQuestion: 0,
        answers: {},
        timeLeft: Math.max(0, durationSeconds - elapsed),
        timer: null,
        get answeredCount() {
            return Object.keys(this.answers).filter(k => this.answers[k]).length;
        },
        startTimer() {
            this.timer = setInterval(() => {
                this.timeLeft--;
                if (this.timeLeft <= 0) {
                    clearInterval(this.timer);
                    document.getElementById('examForm').submit();
                }
            }, 1000);
        },
        formatTime(seconds) {
            if (seconds <= 0) return '00:00';
            const m = Math.floor(seconds / 60);
            const s = seconds % 60;
            return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
        },
        goToQuestion(index) { this.currentQuestion = index; },
        nextQuestion() { if (this.currentQuestion < {{ count($questions) - 1 }}) this.currentQuestion++; },
        prevQuestion() { if (this.currentQuestion > 0) this.currentQuestion--; }
    };
}
</script>
@endpush
@endsection
