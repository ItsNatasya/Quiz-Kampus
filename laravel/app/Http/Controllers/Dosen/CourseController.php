<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::all();

        return view('dosen.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('dosen.courses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_code' => 'required',
            'course_name' => 'required',
            'semester' => 'required'
        ]);

        Course::create([
            'course_code' => $request->course_code,
            'course_name' => $request->course_name,
            'semester' => $request->semester,
            'lecturer_id' => auth()->id()
        ]);

        return redirect()->route('courses.index');
    }
}