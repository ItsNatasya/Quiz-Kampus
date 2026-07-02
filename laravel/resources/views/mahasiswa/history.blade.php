@extends('layouts.mahasiswa')

@section('content')

<h2 class="text-3xl font-bold mb-6">
    Riwayat Nilai
</h2>

<div class="bg-white rounded-xl shadow">

<table class="w-full">

    <thead>

    <tr class="border-b">

        <th class="p-4 text-left">Ujian</th>
        <th class="p-4 text-left">Mata Kuliah</th>
        <th class="p-4 text-left">Nilai</th>
        <th class="p-4 text-left">Tanggal</th>

    </tr>

    </thead>

    <tbody>

    @forelse($results as $result)

    <tr class="border-b">

        <td class="p-4">
            {{ $result->exam->title }}
        </td>

        <td class="p-4">
            {{ $result->exam->course->course_name }}
        </td>

        <td class="p-4 font-bold text-green-600">
            {{ $result->score }}
        </td>

        <td class="p-4">
            {{ $result->created_at->format('d M Y') }}
        </td>

    </tr>

    @empty

    <tr>

        <td colspan="4" class="p-6 text-center">
            Belum ada nilai.
        </td>

    </tr>

    @endforelse

    </tbody>

</table>

</div>

@endsection