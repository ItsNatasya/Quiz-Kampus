<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Attempt;
use Illuminate\Support\Facades\DB;

class RankingController extends Controller
{
    public function index()
    {
        $rankings = Attempt::select(
                'user_id',
                DB::raw('MAX(score) as best_score')
            )
            ->with('user')
            ->groupBy('user_id')
            ->orderByDesc('best_score')
            ->get();

        return view(
            'dosen.rankings.index',
            compact('rankings')
        );
    }
}