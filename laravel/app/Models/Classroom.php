<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Course;

class Classroom extends Model
{
    protected $fillable = [
        'course_id',
        'class_name',
        'class_code'
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function students()
{
    return $this->belongsToMany(
        User::class,
        'classroom_student'
    );
}
}