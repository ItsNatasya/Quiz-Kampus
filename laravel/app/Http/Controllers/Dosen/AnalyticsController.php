<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Attempt;

class AnalyticsController extends Controller
{
    public function index()
    {
        $exams = Exam::with('course')->get();

        foreach ($exams as $exam)
        {
            $attempts = Attempt::where(
                'exam_id',
                $exam->id
            );

            $exam->participants =
                $attempts->count();

            $exam->highest =
                $attempts->max('score') ?? 0;

            $exam->lowest =
                $attempts->min('score') ?? 0;

            $exam->average =
                round(
                    $attempts->avg('score') ?? 0,
                    2
                );
        }

        return view(
            'dosen.analytics.index',
            compact('exams')
        );
    }
    public function detail($id)
{
    $exam = \App\Models\Exam::with('course')
        ->findOrFail($id);

    $students = \App\Models\Attempt::with('user')
        ->where('exam_id', $id)
        ->get()
        ->groupBy('user_id');

    return view(
        'dosen.analytics.detail',
        compact('exam', 'students')
    );
}
}