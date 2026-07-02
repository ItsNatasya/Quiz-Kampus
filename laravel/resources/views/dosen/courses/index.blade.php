@extends('layouts.dosen')

@section('content')

<div class="flex justify-between items-center mb-6">

    <h2 class="text-3xl font-bold">
        Mata Kuliah
    </h2>

    <a href="{{ route('courses.create') }}"
       class="bg-green-600 text-white px-4 py-2 rounded">
        + Tambah Mata Kuliah
    </a>

</div>

<div class="bg-white rounded-xl shadow">

    <table class="w-full">

        <thead>

        <tr class="border-b">

            <th class="p-4 text-left">Kode</th>
            <th class="p-4 text-left">Nama Mata Kuliah</th>
            <th class="p-4 text-left">Semester</th>

        </tr>

        </thead>

        <tbody>

        @foreach($courses as $course)

        <tr class="border-b">

            <td class="p-4">
                {{ $course->course_code }}
            </td>

            <td class="p-4">
                {{ $course->course_name }}
            </td>

            <td class="p-4">
                {{ $course->semester }}
            </td>

        </tr>

        @endforeach

        </tbody>

    </table>

</div>

@endsection