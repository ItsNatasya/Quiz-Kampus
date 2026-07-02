<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Attempt;

class ResultController extends Controller
{
    public function index()
    {
        $results = Attempt::with([
            'user',
            'exam.course'
        ])
        ->latest()
        ->get();

        return view(
            'dosen.results.index',
            compact('results')
        );
    }
}