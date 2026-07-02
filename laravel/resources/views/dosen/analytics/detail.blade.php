@extends('layouts.dosen')

@section('content')

<h2 class="text-3xl font-bold mb-6">
    Detail Hasil Ujian
</h2>

<div class="bg-white rounded-xl shadow p-6 mb-6">

    <h3 class="text-2xl font-bold">
        {{ $exam->title }}
    </h3>

    <p class="text-gray-500">
        Mata Kuliah:
        {{ $exam->course->course_name }}
    </p>

</div>

<div class="bg-white rounded-xl shadow overflow-hidden">

<table class="w-full">

    <thead class="bg-gray-100">

<tr>

    <th class="p-4">No</th>
    <th class="p-4">Mahasiswa</th>
    <th class="p-4">Nilai Terbaik</th>
    <th class="p-4">Jumlah Percobaan</th>
    <th class="p-4">Pindah Tab</th>

</tr>

</thead>

    <tbody>

@foreach($students as $studentAttempts)

<tr class="border-b">

    <td class="p-4">
        {{ $loop->iteration }}
    </td>

    <td class="p-4">
        {{ $studentAttempts->first()->user->name }}
    </td>

    <td class="p-4 font-bold text-green-600">
        {{ $studentAttempts->max('score') }}
    </td>

    <td class="p-4">
        {{ $studentAttempts->count() }}x
    </td>

    <td class="p-4">
    {{ $studentAttempts->sum('tab_switches') }}
</td>

</tr>

@endforeach

</tbody>

</table>

</div>

@endsection