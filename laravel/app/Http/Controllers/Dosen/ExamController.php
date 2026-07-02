<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\Course;
use App\Models\Classroom;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::with(['course', 'classroom'])->get();

        return view('dosen.exams.index', compact('exams'));
    }

    public function create()
    {
        $courses = Course::all();
        $classrooms = Classroom::all();

        return view(
            'dosen.exams.create',
            compact('courses', 'classrooms')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required',
            'classroom_id' => 'required',
            'title' => 'required',
            'duration' => 'required'
        ]);

        Exam::create([
            'course_id' => $request->course_id,
            'classroom_id' => $request->classroom_id,
            'title' => $request->title,
            'duration' => $request->duration,
            'is_active' => true
        ]);

        return redirect()->route('exams.index');
    }
}