@extends('layouts.dosen')

@section('content')

<h2 class="text-3xl font-bold mb-6">
    Analitik Ujian
</h2>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

@foreach($exams as $exam)

<div class="bg-white rounded-xl shadow p-6">

    <h3 class="text-xl font-bold">
        {{ $exam->title }}
    </h3>

    <p class="text-gray-500 mb-4">
        {{ $exam->course->course_name }}
    </p>

    <div class="space-y-2">

        <p>
            👥 Peserta:
            <b>{{ $exam->participants }}</b>
        </p>

        <p>
            🏆 Nilai Tertinggi:
            <b>{{ $exam->highest }}</b>
        </p>

        <p>
            📉 Nilai Terendah:
            <b>{{ $exam->lowest }}</b>
        </p>

        <p>
            📊 Rata-rata:
            <b>{{ $exam->average }}</b>
        </p>

        <a
    href="{{ route('analytics.detail', $exam->id) }}"
    class="inline-block mt-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">

    Lihat Detail

</a>

    </div>

</div>

@endforeach

</div>

@endsection