@extends('layouts.mahasiswa')

@section('content')

<div class="max-w-xl mx-auto">

    <div class="bg-white rounded-xl shadow p-8 text-center">

        <h2 class="text-3xl font-bold mb-4">
            Hasil Ujian
        </h2>

        <div class="text-6xl font-bold text-green-600 mb-4">
            {{ session('score') }}
        </div>

        <p>
            Nilai berhasil disimpan.
        </p>

    </div>

</div>

@endsection