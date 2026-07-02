@extends('layouts.mahasiswa')

@section('content')

<h2 class="text-3xl font-bold mb-6">
    Daftar Ujian
</h2>

@if($exams->count() == 0)

<div class="bg-yellow-100 text-yellow-700 p-4 rounded">
    Belum ada ujian yang tersedia untuk kelas yang kamu ikuti.
</div>

@else

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

@foreach($exams as $exam)

<div class="bg-white rounded-xl shadow p-5">

    <h3 class="text-xl font-bold">
        {{ $exam->title }}
    </h3>

    <p class="text-gray-500 mt-2">
        Mata Kuliah:
        {{ $exam->course->course_name }}
    </p>

    <p class="text-gray-500">
        Kelas:
        {{ $exam->classroom->class_name ?? '-' }}
    </p>

    <p class="mt-3">
        Durasi: {{ $exam->duration }} menit
    </p>

 @if($exam->last_score !== null)

    <div class="mt-3 text-blue-600 font-semibold">
        Nilai Terakhir: {{ $exam->last_score }}
    </div>

    <a
        href="{{ route('quiz.start', $exam->id) }}"
        class="mt-4 inline-block bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">

        Ulangi Ujian

    </a>

@else

    <div class="mt-3 text-gray-500">
        Belum Pernah Mengerjakan
    </div>

    <a
        href="{{ route('quiz.start', $exam->id) }}"
        class="mt-4 inline-block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">

        Mulai Ujian

    </a>

@endif

</div>

@endforeach

</div>

@endif

@endsection