@extends('layouts.dosen')

@section('content')

<div class="flex justify-between mb-6">

    <h2 class="text-3xl font-bold">
        Daftar Ujian
    </h2>

    <a href="{{ route('exams.create') }}"
       class="bg-green-600 text-white px-4 py-2 rounded">

       + Tambah Ujian

    </a>

</div>

<div class="bg-white rounded-xl shadow overflow-hidden">

<table class="w-full">

    <thead>

    <tr class="border-b bg-gray-100">

        <th class="p-4 text-left">Mata Kuliah</th>
        <th class="p-4 text-left">Kelas</th>
        <th class="p-4 text-left">Nama Ujian</th>
        <th class="p-4 text-left">Durasi</th>
        <th class="p-4 text-left">Aksi</th>

    </tr>

    </thead>

    <tbody>

    @forelse($exams as $exam)

    <tr class="border-b">

        <td class="p-4">
            {{ $exam->course->course_name }}
        </td>

        <td class="p-4">
            {{ $exam->classroom->class_name ?? '-' }}
        </td>

        <td class="p-4">
            {{ $exam->title }}
        </td>

        <td class="p-4">
            {{ $exam->duration }} menit
        </td>

        <td class="p-4">

            <a
                href="{{ route('questions.index', $exam->id) }}"
                class="bg-blue-600 text-white px-3 py-1 rounded">

                Kelola Soal

            </a>

        </td>

    </tr>

    @empty

    <tr>

        <td colspan="5" class="p-6 text-center text-gray-500">
            Belum ada ujian.
        </td>

    </tr>

    @endforelse

    </tbody>

</table>

</div>

@endsection