<div x-data="{ timeLeft: @entangle('timeLeft'), timer: null }" x-init="
    timer = setInterval(() => {
        timeLeft--;
        if (timeLeft <= 0) {
            clearInterval(timer);
            $wire.submitExam();
        }
    }, 1000);
    $cleanup(() => clearInterval(timer));
">
    @if($isSubmitted)
    <div class="max-w-2xl mx-auto text-center py-12">
        <div class="w-20 h-20 mx-auto rounded-full bg-green-100 flex items-center justify-center mb-6">
            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Exam Submitted</h2>
        <p class="text-gray-500 mb-6">Your exam has been submitted successfully.</p>
        <div class="bg-white rounded-xl border p-6 inline-block">
            <p class="text-sm text-gray-500">Your Score</p>
            <p class="text-4xl font-bold text-blue-600">{{ $attempt->obtained_marks }}/{{ $exam->total_marks }}</p>
        </div>
        <div class="mt-6">
            <a href="{{ route('student.online-exams.index') }}" class="text-blue-600 hover:underline">Back to Online Exams</a>
        </div>
    </div>
    @else
    {{-- Timer --}}
    <div class="sticky top-0 z-30 bg-white border-b shadow-sm py-3 px-4 mb-6 -mx-4 sm:-mx-6 lg:-mx-8 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-gray-900 text-sm truncate">{{ $exam->title }}</h2>
            <div class="flex items-center gap-4">
                <div class="text-center">
                    <p class="text-xs text-gray-500">Time Left</p>
                    <p class="font-mono text-lg font-bold" :class="timeLeft <= 300 ? 'text-red-600 animate-pulse' : 'text-blue-600'"
                        x-text="Math.floor(timeLeft/60).toString().padStart(2,'0') + ':' + (timeLeft%60).toString().padStart(2,'0')"></p>
                </div>
                <div class="text-center hidden sm:block">
                    <p class="text-xs text-gray-500">Answered</p>
                    <p class="font-bold text-gray-900">{{ collect($answers)->filter()->count() }}/{{ count($questions) }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Question Navigator --}}
    <div class="bg-white rounded-xl border p-4 mb-6">
        <p class="text-xs text-gray-500 mb-2">Questions</p>
        <div class="flex flex-wrap gap-2">
            @foreach($questions as $index => $question)
            <button wire:click="goToQuestion({{ $index }})"
                class="w-8 h-8 rounded text-xs font-semibold border transition-colors {{ isset($answers[$question['id']]) ? 'bg-green-500 text-white border-green-500' : ($currentQuestion === $index ? 'bg-blue-500 text-white border-blue-500' : 'bg-white text-gray-700 border-gray-300 hover:border-blue-300') }}">
                {{ $index + 1 }}
            </button>
            @endforeach
        </div>
    </div>

    {{-- Current Question --}}
    @if(isset($questions[$currentQuestion]))
    @php $q = $questions[$currentQuestion]; @endphp
    <div class="bg-white rounded-xl border p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <span class="text-sm text-gray-500">Question {{ $currentQuestion + 1 }} of {{ count($questions) }}</span>
            <span class="text-sm text-gray-500">Marks: {{ $q['marks'] }}</span>
        </div>
        <p class="text-gray-900 font-medium mb-6">{{ $q['question'] }}</p>
        <div class="space-y-3">
            @foreach(['a' => $q['option_a'] ?? null, 'b' => $q['option_b'] ?? null, 'c' => $q['option_c'] ?? null, 'd' => $q['option_d'] ?? null] as $key => $option)
            @if($option)
            <button wire:click="selectAnswer('{{ $q['id'] }}', '{{ $key }}')"
                class="w-full flex items-center gap-3 p-3 rounded-lg border text-left transition-colors {{ ($answers[$q['id']] ?? '') === $key ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:bg-gray-50' }}">
                <span class="w-6 h-6 rounded-full border flex items-center justify-center text-xs font-semibold {{ ($answers[$q['id']] ?? '') === $key ? 'bg-blue-500 text-white border-blue-500' : 'border-gray-300 text-gray-500' }}">{{ strtoupper($key) }}</span>
                <span class="text-sm">{{ $option }}</span>
            </button>
            @endif
            @endforeach
        </div>
    </div>
    @endif

    {{-- Navigation --}}
    <div class="flex items-center justify-between">
        @if($currentQuestion > 0)
        <button wire:click="prevQuestion" class="bg-gray-200 text-gray-700 px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-gray-300">Previous</button>
        @else
        <div></div>
        @endif
        <div class="flex gap-3">
            @if($currentQuestion < count($questions) - 1)
            <button wire:click="nextQuestion" class="bg-blue-600 text-white px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-blue-700">Next</button>
            @endif
            <button wire:click="submitExam" class="bg-green-600 text-white px-6 py-2.5 rounded-lg text-sm font-medium hover:bg-green-700"
                    onclick="return confirm('Are you sure you want to submit? You cannot change your answers after submission.')">Submit Exam</button>
        </div>
    </div>
    @endif
</div>
