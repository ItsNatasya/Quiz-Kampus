@extends('layouts.dosen')

@section('content')

<h2 class="text-3xl font-bold mb-6">
    Tambah Kelas
</h2>

<form
    action="{{ route('classrooms.store') }}"
    method="POST"
    class="bg-white p-6 rounded shadow">

@csrf

<div class="mb-4">

    <label>Mata Kuliah</label>

    <select
        name="course_id"
        class="w-full border rounded p-3">

        @foreach($courses as $course)

        <option value="{{ $course->id }}">
            {{ $course->course_name }}
        </option>

        @endforeach

    </select>

</div>

<div class="mb-4">

    <label>Nama Kelas</label>

    <input
        type="text"
        name="class_name"
        class="w-full border rounded p-3">

</div>

<button
    class="bg-green-600 text-white px-5 py-2 rounded">

    Simpan

</button>

</form>

@endsection