<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Exam;

class QuestionController extends Controller
{
    public function index(Exam $exam)
    {
        $questions = $exam->questions;

        return view(
            'dosen.questions.index',
            compact('exam', 'questions')
        );
    }

    public function create(Exam $exam)
    {
        return view(
            'dosen.questions.create',
            compact('exam')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'exam_id' => 'required',
            'question_text' => 'required',
            'option_a' => 'required',
            'option_b' => 'required',
            'option_c' => 'required',
            'option_d' => 'required',
            'correct_answer' => 'required'
        ]);

        Question::create($request->all());

        return redirect()->route(
            'questions.index',
            $request->exam_id
        );
    }
}