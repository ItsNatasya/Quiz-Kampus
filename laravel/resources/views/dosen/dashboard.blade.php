@extends('layouts.dosen')

@section('content')

<h2 class="text-3xl font-bold mb-6">
    Dashboard Dosen
</h2>

<div class="grid grid-cols-3 gap-6">

    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-gray-500">
            Mata Kuliah
        </h3>

        <p class="text-3xl font-bold text-green-600">
            0
        </p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-gray-500">
            Ujian
        </h3>

        <p class="text-3xl font-bold text-blue-600">
            0
        </p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="text-gray-500">
            Mahasiswa
        </h3>

        <p class="text-3xl font-bold text-purple-600">
            0
        </p>
    </div>

</div>

@endsection