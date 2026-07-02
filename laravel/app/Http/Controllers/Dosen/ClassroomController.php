<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Course;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    public function index()
    {
        $classrooms = Classroom::with('course')->get();

        return view(
            'dosen.classrooms.index',
            compact('classrooms')
        );
    }

    public function create()
    {
        $courses = Course::all();

        return view(
            'dosen.classrooms.create',
            compact('courses')
        );
    }

    public function store(Request $request)
    {
        Classroom::create([
            'course_id' => $request->course_id,
            'class_name' => $request->class_name,
            'class_code' => strtoupper(substr(md5(time()),0,6))
        ]);

        return redirect()->route('classrooms.index');
    }
}