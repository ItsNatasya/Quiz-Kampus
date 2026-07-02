<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    public function joinForm()
    {
        return view('mahasiswa.classrooms.join');
    }

    public function join(Request $request)
    {
        $classroom = Classroom::where(
            'class_code',
            $request->class_code
        )->first();

        if (!$classroom)
        {
            return back()
                ->with('error','Kode kelas tidak ditemukan');
        }

        auth()->user()
            ->classrooms()
            ->syncWithoutDetaching(
                [$classroom->id]
            );

        return redirect()
            ->route('mahasiswa.classrooms');
    }

    public function myClasses()
    {
        $classrooms = auth()
            ->user()
            ->classrooms;

        return view(
            'mahasiswa.classrooms.index',
            compact('classrooms')
        );
    }
}