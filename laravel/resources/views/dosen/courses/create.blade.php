@extends('layouts.dosen')

@section('content')

<div class="max-w-2xl">

    <h2 class="text-3xl font-bold mb-6">
        Tambah Mata Kuliah
    </h2>

    <div class="bg-white p-6 rounded-xl shadow">

        <form action="{{ route('courses.store') }}" method="POST">

            @csrf

            <div class="mb-4">
                <label class="block mb-2 font-semibold">
                    Kode Mata Kuliah
                </label>

                <input
                    type="text"
                    name="course_code"
                    class="w-full border rounded-lg p-3"
                    placeholder="Contoh: IF301"
                    required>
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-semibold">
                    Nama Mata Kuliah
                </label>

                <input
                    type="text"
                    name="course_name"
                    class="w-full border rounded-lg p-3"
                    placeholder="Contoh: Basis Data"
                    required>
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-semibold">
                    Semester
                </label>

                <input
                    type="text"
                    name="semester"
                    class="w-full border rounded-lg p-3"
                    placeholder="Contoh: 5"
                    required>
            </div>

            <div class="flex gap-3">

                <button
                    type="submit"
                    class="bg-green-600 text-white px-5 py-2 rounded-lg">
                    Simpan
                </button>

                <a href="{{ route('courses.index') }}"
                   class="bg-gray-500 text-white px-5 py-2 rounded-lg">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

@endsection