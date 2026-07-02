<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\Dosen\DashboardController as DosenDashboardController;
use App\Http\Controllers\Dosen\CourseController;
use App\Http\Controllers\Dosen\ExamController;
use App\Http\Controllers\Dosen\QuestionController;
use App\Http\Controllers\Mahasiswa\QuizController;
use App\Http\Controllers\Mahasiswa\ExamController as MahasiswaExamController;
use App\Http\Controllers\Dosen\ClassroomController;
use App\Http\Controllers\Mahasiswa\ClassroomController as MahasiswaClassroomController;
use App\Http\Controllers\Mahasiswa\ResultController;
use App\Http\Controllers\Dosen\ResultController as DosenResultController;
use App\Http\Controllers\Dosen\RankingController;
use App\Http\Controllers\Dosen\AnalyticsController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Redirect Dashboard Berdasarkan Role
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    if (auth()->user()->role === 'dosen') {
        return redirect('/dosen/dashboard');
    }

    return redirect('/mahasiswa/dashboard');

})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Dashboard Mahasiswa
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/mahasiswa/dashboard', function () {
        return view('mahasiswa.dashboard');
    })->name('mahasiswa.dashboard');
    Route::get('/exams', [ExamController::class,'index'])
    ->name('exams.index');

Route::get('/exams/create', [ExamController::class,'create'])
    ->name('exams.create');

Route::post('/exams', [ExamController::class,'store'])
    ->name('exams.store');

});

/*
|--------------------------------------------------------------------------
| Dashboard Dosen
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/dosen/dashboard', function () {
        return view('dosen.dashboard');
    })->name('dosen.dashboard');

});
Route::middleware(['auth'])->group(function () {

    Route::get('/courses', [CourseController::class, 'index'])
        ->name('courses.index');

    Route::get('/courses/create', [CourseController::class, 'create'])
        ->name('courses.create');

    Route::post('/courses', [CourseController::class, 'store'])
        ->name('courses.store');

        Route::get('/questions/{exam}', [QuestionController::class, 'index'])
    ->name('questions.index');

Route::get('/questions/{exam}/create', [QuestionController::class, 'create'])
    ->name('questions.create');

Route::post('/questions', [QuestionController::class, 'store'])
    ->name('questions.store');

    Route::get(
    '/quiz/{exam}',
    [QuizController::class, 'start']
)->name('quiz.start');

Route::post(
    '/quiz/{exam}/submit',
    [QuizController::class, 'submit']
)->name('quiz.submit');

Route::get('/mahasiswa/result', function () {

    return view('mahasiswa.result');

})->name('mahasiswa.result');

Route::get(
    '/mahasiswa/exams',
    [MahasiswaExamController::class, 'index']
)->name('mahasiswa.exams.index');

Route::get('/mahasiswa/dashboard', function () {
    return view('mahasiswa.dashboard');
})->middleware('auth')->name('mahasiswa.dashboard');


Route::get('/classrooms',
    [ClassroomController::class,'index'])
    ->name('classrooms.index');

Route::get('/classrooms/create',
    [ClassroomController::class,'create'])
    ->name('classrooms.create');

Route::post('/classrooms',
    [ClassroomController::class,'store'])
    ->name('classrooms.store');

    Route::get(
    '/mahasiswa/join-class',
    [MahasiswaClassroomController::class,'joinForm']
)->name('join.class');

Route::post(
    '/mahasiswa/join-class',
    [MahasiswaClassroomController::class,'join']
)->name('join.class.store');

Route::get(
    '/mahasiswa/classes',
    [MahasiswaClassroomController::class,'myClasses']
)->name('mahasiswa.classrooms');

Route::get(
    '/mahasiswa/history',
    [ResultController::class, 'index']
)->name('mahasiswa.history');

Route::get(
    '/results',
    [DosenResultController::class,'index']
)->name('results.index');

Route::get(
    '/rankings',
    [RankingController::class,'index']
)->name('rankings.index');
Route::get(
    '/analytics',
    [AnalyticsController::class,'index']
)->name('analytics.index');

Route::get(
    '/analytics/{id}',
    [AnalyticsController::class, 'detail']
)->name('analytics.detail');

});

/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

require __DIR__.'/auth.php';