<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\Question;
use App\Models\Attempt;

class QuizController extends Controller
{
    public function start(Exam $exam)
    {
        $questions = $exam->questions;

        return view(
            'mahasiswa.quiz.start',
            compact('exam','questions')
        );
    }

    public function submit(Request $request, Exam $exam)
    {
        $totalQuestions = $exam->questions->count();

$correctAnswers = 0;

foreach($exam->questions as $question)
{
    $answer = $request->input(
        'question_'.$question->id
    );

    if($answer == $question->correct_answer)
    {
        $correctAnswers++;
    }
}

$score = ($correctAnswers / $totalQuestions) * 100;

        Attempt::create([
    'user_id' => auth()->id(),
    'exam_id' => $exam->id,
    'score' => $score,
    'started_at' => now(),
    'submitted_at' => now(),
]);

        return redirect()
            ->route('mahasiswa.result')
            ->with('score',$score);
    }
}