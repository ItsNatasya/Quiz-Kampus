<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Exam;

class Attempt extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'exam_id',
    'score',
    'tab_switches',
    'started_at',
    'submitted_at'
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}