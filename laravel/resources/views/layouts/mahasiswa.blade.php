<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Kampus - Mahasiswa</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-slate-50 text-gray-800 font-sans antialiased overflow-hidden">

    <div class="flex h-screen w-full">

        <aside class="w-72 bg-white shadow-lg flex flex-col justify-between h-full z-20">
            
            <div>
                <div class="p-6 border-b border-gray-100">
                    <h1 class="text-2xl font-bold text-green-600 tracking-tight">
                        🎓 QuizKampus
                    </h1>
                    <p class="text-gray-500 text-sm mt-1">
                        Learning Management System
                    </p>
                </div>

                <nav class="p-4 space-y-2 overflow-y-auto">
                    <a href="{{ route('mahasiswa.dashboard') }}"
                       class="flex items-center gap-3 p-3 rounded-xl bg-green-500 text-white font-medium shadow-sm transition-transform hover:scale-[1.02]">
                        🏠 Dashboard
                    </a>

                    <a href="{{ route('mahasiswa.exams.index') }}"
                       class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-100 text-gray-600 font-medium transition-colors">
                        📝 Ujian
                    </a>

                    <a href="{{ route('mahasiswa.classrooms') }}"
                       class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-100 text-gray-600 font-medium transition-colors">
                        👨‍🏫 Kelas Saya
                    </a>

                    <a href="{{ route('join.class') }}"
                       class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-100 text-gray-600 font-medium transition-colors">
                        ➕ Join Kelas
                    </a>

                    <a href="{{ route('mahasiswa.history') }}"
                       class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-100 text-gray-600 font-medium transition-colors">
                        📊 Riwayat Nilai
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-gray-100">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-2 bg-red-500 text-white font-medium p-3 rounded-xl hover:bg-red-600 shadow-sm transition-colors">
                        Logout
                    </button>
                </form>
            </div>

        </aside>

        <main class="flex-1 flex flex-col h-screen overflow-hidden">

            <header class="bg-white px-8 py-4 shadow-sm flex justify-between items-center z-10 sticky top-0">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">
                        Dashboard Mahasiswa
                    </h2>
                    <p class="text-gray-500 text-sm mt-0.5">
                        Selamat datang kembali 👋
                    </p>
                </div>

                <div class="flex items-center gap-5">
                    <input
                        type="text"
                        placeholder="Cari ujian..."
                        class="border border-gray-200 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-green-500 focus:border-transparent rounded-xl px-4 py-2 w-64 text-sm transition-all outline-none">

                    <div class="bg-green-100 text-green-700 px-4 py-2 rounded-xl font-bold text-sm shadow-sm flex items-center gap-2">
                        {{ auth()->user()->name }}
                    </div>
                </div>
            </header>

            <section class="flex-1 overflow-y-auto p-8 bg-slate-50">
                @yield('content')
            </section>

        </main>

    </div>

</body>
</html>