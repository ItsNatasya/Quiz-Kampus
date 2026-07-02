<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Attempt;

class ExamController extends Controller
{
    public function index()
{
    $classroomIds = auth()
        ->user()
        ->classrooms
        ->pluck('id');

    $exams = Exam::with([
            'course',
            'classroom'
        ])
        ->whereIn(
            'classroom_id',
            $classroomIds
        )
        ->get();

    foreach ($exams as $exam) {

        $lastAttempt = Attempt::where(
                'user_id',
                auth()->id()
            )
            ->where(
                'exam_id',
                $exam->id
            )
            ->latest()
            ->first();

        $exam->last_score =
            $lastAttempt?->score;
    }

    return view(
        'mahasiswa.exams.index',
        compact('exams')
    );
}
}