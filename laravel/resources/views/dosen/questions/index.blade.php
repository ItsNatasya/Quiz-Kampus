@extends('layouts.dosen')

@section('content')

<div class="flex justify-between mb-6">

    <h2 class="text-3xl font-bold">
        Soal - {{ $exam->title }}
    </h2>

    <a
        href="{{ route('questions.create', $exam->id) }}"
        class="bg-green-600 text-white px-4 py-2 rounded">

        + Tambah Soal

    </a>

</div>

<div class="bg-white rounded-xl shadow p-4">

@foreach($questions as $question)

<div class="border-b py-4">

    <p class="font-bold">
        {{ $loop->iteration }}.
        {{ $question->question_text }}
    </p>

    <p>A. {{ $question->option_a }}</p>
    <p>B. {{ $question->option_b }}</p>
    <p>C. {{ $question->option_c }}</p>
    <p>D. {{ $question->option_d }}</p>

    <p class="text-green-600 mt-2">
        Jawaban: {{ $question->correct_answer }}
    </p>

</div>

@endforeach

</div>

@endsection