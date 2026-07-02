<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Kampus - Dosen</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-green-700 text-white flex flex-col">

        <!-- Logo -->
        <div class="p-6 border-b border-green-600">

            <h1 class="text-2xl font-bold">
                QuizKampus
            </h1>

            <p class="text-sm text-green-200 mt-1">
                Panel Dosen
            </p>

        </div>

        <!-- Menu -->
        <nav class="flex-1 p-4 space-y-2">

            <a href="/dosen/dashboard"
               class="block p-3 rounded-lg hover:bg-green-600 transition">
                🏠 Dashboard
            </a>

            <a href="/courses"
               class="block p-3 rounded-lg hover:bg-green-600 transition">
                📚 Mata Kuliah
            </a>

            <a href="{{ route('classrooms.index') }}"
               class="block p-3 rounded-lg hover:bg-green-600 transition">
                👨‍🏫 Kelas
            </a>

            <a href="{{ route('exams.index') }}"
               class="block p-3 rounded-lg hover:bg-green-600 transition">
                📝 Ujian
            </a>

            <a href="{{ route('results.index') }}"
   class="block p-3 rounded-lg hover:bg-green-600 transition">
    📊 Nilai Mahasiswa
</a>


<a href="{{ route('analytics.index') }}"
   class="block p-3 rounded-lg hover:bg-green-600 transition">
    📊 Analitik Ujian
</a>

            

        </nav>

        <!-- Logout -->
        <div class="p-4 border-t border-green-600">

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button
                    type="submit"
                    class="w-full bg-red-500 hover:bg-red-600 p-3 rounded-lg transition">

                    Logout

                </button>

            </form>

        </div>

    </aside>

    <!-- Content -->
    <main class="flex-1">

        <!-- Header -->
        <header class="bg-white shadow px-6 py-4 flex justify-between items-center">

            <div>

                <h2 class="text-xl font-bold">
                    Dashboard Dosen
                </h2>

                <p class="text-sm text-gray-500">
                    Selamat datang kembali
                </p>

            </div>

            <div class="bg-green-100 text-green-700 px-4 py-2 rounded-lg font-medium">
                {{ auth()->user()->name }}
                
            </div>

        </header>

        <!-- Page Content -->
        <section class="p-6">

            @yield('content')

        </section>

    </main>

</div>

</body>
</html>