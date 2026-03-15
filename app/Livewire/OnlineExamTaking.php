<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\OnlineExam;
use App\Models\OnlineExamAttempt;

class OnlineExamTaking extends Component
{
    public OnlineExam $exam;
    public $attempt;
    public $questions = [];
    public $currentQuestion = 0;
    public $answers = [];
    public $timeLeft = 0;
    public $isSubmitted = false;

    public function mount(OnlineExam $exam)
    {
        $this->exam = $exam->load('questions');
        $this->questions = $exam->questions->toArray();

        $student = auth()->user()->student;
        $this->attempt = OnlineExamAttempt::firstOrCreate(
            [
                'online_exam_id' => $this->exam->id,
                'student_id' => $student->id,
            ],
            [
                'started_at' => now(),
                'answers' => [],
            ]
        );

        if ($this->attempt->is_completed) {
            $this->isSubmitted = true;
            return;
        }

        $this->answers = $this->attempt->answers ?? [];
        $elapsed = now()->diffInSeconds($this->attempt->started_at);
        $this->timeLeft = max(0, ($this->exam->duration * 60) - $elapsed);

        if ($this->timeLeft <= 0) {
            $this->submitExam();
        }
    }

    public function selectAnswer($questionId, $answer)
    {
        $this->answers[$questionId] = $answer;
        $this->attempt->update(['answers' => $this->answers]);
    }

    public function nextQuestion()
    {
        if ($this->currentQuestion < count($this->questions) - 1) {
            $this->currentQuestion++;
        }
    }

    public function prevQuestion()
    {
        if ($this->currentQuestion > 0) {
            $this->currentQuestion--;
        }
    }

    public function goToQuestion($index)
    {
        $this->currentQuestion = $index;
    }

    public function submitExam()
    {
        $totalMarks = 0;
        $obtainedMarks = 0;

        foreach ($this->exam->questions as $question) {
            $totalMarks += $question->marks;
            $studentAnswer = $this->answers[$question->id] ?? null;
            if ($studentAnswer === $question->correct_answer) {
                $obtainedMarks += $question->marks;
            }
        }

        $this->attempt->update([
            'answers' => $this->answers,
            'obtained_marks' => $obtainedMarks,
            'is_completed' => true,
            'submitted_at' => now(),
        ]);

        $this->isSubmitted = true;
    }

    public function render()
    {
        return view('livewire.online-exam-taking');
    }
}
