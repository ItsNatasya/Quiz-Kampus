@extends('layouts.dosen')

@section('content')

<h2 class="text-3xl font-bold mb-6">
    Tambah Soal
</h2>

<div class="bg-white p-6 rounded-xl shadow">

<form action="{{ route('questions.store') }}"
      method="POST">

@csrf

<input
    type="hidden"
    name="exam_id"
    value="{{ $exam->id }}">

<div class="mb-4">

<label>Pertanyaan</label>

<textarea
    name="question_text"
    class="w-full border p-3 rounded"></textarea>

</div>

<div class="mb-4">

<label>Opsi A</label>

<input
    type="text"
    name="option_a"
    class="w-full border p-3 rounded">

</div>

<div class="mb-4">

<label>Opsi B</label>

<input
    type="text"
    name="option_b"
    class="w-full border p-3 rounded">

</div>

<div class="mb-4">

<label>Opsi C</label>

<input
    type="text"
    name="option_c"
    class="w-full border p-3 rounded">

</div>

<div class="mb-4">

<label>Opsi D</label>

<input
    type="text"
    name="option_d"
    class="w-full border p-3 rounded">

</div>

<div class="mb-4">

<label>Jawaban Benar</label>

<select
    name="correct_answer"
    class="w-full border p-3 rounded">

    <option value="A">A</option>
    <option value="B">B</option>
    <option value="C">C</option>
    <option value="D">D</option>

</select>

</div>

<button
    class="bg-green-600 text-white px-5 py-2 rounded">

    Simpan Soal

</button>

</form>

</div>

@endsection