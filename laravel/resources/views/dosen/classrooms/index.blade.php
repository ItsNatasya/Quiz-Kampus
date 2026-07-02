@extends('layouts.dosen')

@section('content')

<div class="flex justify-between mb-6">

    <h2 class="text-3xl font-bold">
        Daftar Kelas
    </h2>

    <a
        href="{{ route('classrooms.create') }}"
        class="bg-green-600 text-white px-4 py-2 rounded">

        + Tambah Kelas

    </a>

</div>

<table class="w-full bg-white shadow rounded">

    <thead>
        <tr>
            <th class="p-4">Mata Kuliah</th>
            <th class="p-4">Nama Kelas</th>
            <th class="p-4">Kode Kelas</th>
        </tr>
    </thead>

    <tbody>

        @foreach($classrooms as $classroom)

        <tr class="border-t">

            <td class="p-4">
                {{ $classroom->course->course_name }}
            </td>

            <td class="p-4">
                {{ $classroom->class_name }}
            </td>

            <td class="p-4 font-bold text-green-600">
                {{ $classroom->class_code }}
            </td>

        </tr>

        @endforeach

    </tbody>

</table>

@endsection