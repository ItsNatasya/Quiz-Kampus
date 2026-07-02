@extends('layouts.dosen')

@section('content')

<h2 class="text-3xl font-bold mb-6">
    Ranking Mahasiswa
</h2>

<div class="bg-white rounded-xl shadow overflow-hidden">

<table class="w-full">

    <thead class="bg-gray-100">

        <tr>

            <th class="p-4">Rank</th>
            <th class="p-4">Nama</th>
            <th class="p-4">Nilai Tertinggi</th>

        </tr>

    </thead>

    <tbody>

    @foreach($rankings as $ranking)

    <tr class="border-b">

        <td class="p-4">
            {{ $loop->iteration }}
        </td>

        <td class="p-4">
            {{ $ranking->user->name }}
        </td>

        <td class="p-4 font-bold text-green-600">
            {{ $ranking->best_score }}
        </td>

    </tr>

    @endforeach

    </tbody>

</table>

</div>

@endsection