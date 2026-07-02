@extends('layouts.dosen')

@section('content')

<h2 class="text-3xl font-bold mb-6">
    Tambah Ujian
</h2>

<div class="bg-white p-6 rounded-xl shadow">

<form action="{{ route('exams.store') }}" method="POST">

    @csrf

    <div class="mb-4">

        <label class="block mb-2 font-semibold">
            Mata Kuliah
        </label>

        <select
            name="course_id"
            class="w-full border p-3 rounded">

            @foreach($courses as $course)

                <option value="{{ $course->id }}">
                    {{ $course->course_name }}
                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-4">

        <label class="block mb-2 font-semibold">
            Kelas
        </label>

        <select
            name="classroom_id"
            class="w-full border p-3 rounded">

            @foreach($classrooms as $classroom)

                <option value="{{ $classroom->id }}">
                    {{ $classroom->class_name }}
                </option>

            @endforeach

        </select>

    </div>

    <div class="mb-4">

        <label class="block mb-2 font-semibold">
            Nama Ujian
        </label>

        <input
            type="text"
            name="title"
            class="w-full border p-3 rounded">

    </div>

    <div class="mb-4">

        <label class="block mb-2 font-semibold">
            Durasi (menit)
        </label>

        <input
            type="number"
            name="duration"
            class="w-full border p-3 rounded">

    </div>

    <button
        type="submit"
        class="bg-green-600 text-white px-5 py-2 rounded">

        Simpan

    </button>

</form>

</div>

@endsection