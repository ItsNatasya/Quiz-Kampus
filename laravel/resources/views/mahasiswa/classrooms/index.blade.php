@extends('layouts.mahasiswa')

@section('content')

<h2 class="text-3xl font-bold mb-6">
    Kelas Saya
</h2>

@foreach($classrooms as $classroom)

<div class="bg-white rounded-xl shadow p-5 mb-4">

    <h3 class="font-bold text-xl">
        {{ $classroom->class_name }}
    </h3>

    <p>
        {{ $classroom->course->course_name }}
    </p>

    <p class="text-green-600 font-bold mt-2">
        {{ $classroom->class_code }}
    </p>

</div>

@endforeach

@endsection