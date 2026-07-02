@extends('layouts.mahasiswa')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Dashboard Mahasiswa
</h1>

<div class="grid grid-cols-3 gap-6 mb-8">

    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-gray-500">Total Ujian</h3>
        <p class="text-3xl font-bold">-</p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-gray-500">Sudah Dikerjakan</h3>
        <p class="text-3xl font-bold">-</p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-gray-500">Ranking</h3>
        <p class="text-3xl font-bold">-</p>
    </div>

</div>

<div class="bg-white p-6 rounded-xl shadow">

    <h2 class="text-xl font-bold mb-4">
        Menu Mahasiswa
    </h2>

    <a
        href="{{ route('mahasiswa.exams.index') }}"
        class="bg-green-600 text-white px-5 py-3 rounded">

        Lihat Daftar Ujian

    </a>

</div>

@endsection