@extends('layouts.mahasiswa')

@section('content')

<h2 class="text-3xl font-bold mb-6">
    Join Kelas
</h2>

@if(session('error'))

<div class="bg-red-100 text-red-600 p-3 rounded mb-4">
    {{ session('error') }}
</div>

@endif

<form
    action="{{ route('join.class.store') }}"
    method="POST"
    class="bg-white p-6 rounded shadow">

@csrf

<input
    type="text"
    name="class_code"
    placeholder="Masukkan kode kelas"
    class="w-full border p-3 rounded mb-4">

<button
    class="bg-green-600 text-white px-5 py-2 rounded">

    Join

</button>

</form>

@endsection