<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Attempt;

class ResultController extends Controller
{
    public function index()
    {
        $results = Attempt::with([
            'exam.course'
        ])
        ->where('user_id', auth()->id())
        ->latest()
        ->get();

        return view(
            'mahasiswa.history',
            compact('results')
        );
    }
}