<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIAKAD Sekolah')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 text-slate-800 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-indigo-700 text-white shadow-md mb-8">
        <div class="max-w-5xl mx-auto px-4 py-3.5 flex items-center justify-between">
            <div class="flex items-center space-x-6">
                <a href="{{ url('/nilai/index') }}" class="font-bold text-lg tracking-tight">SIAKAD Sekolah</a>
                <div class="flex space-x-2 text-sm">
                    <a href="{{ url('/nilai/index') }}"
                        class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('nilai.*') ? 'bg-indigo-800 font-semibold text-white' : 'text-indigo-200 hover:text-white hover:bg-indigo-600' }}">
                        Data Nilai
                    </a>
                    <a href="{{ url('/siswa/index') }}"
                        class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('siswa.*') ? 'bg-indigo-800 font-semibold text-white' : 'text-indigo-200 hover:text-white hover:bg-indigo-600' }}">
                        Data Siswa
                    </a>
                    <a href="{{ url('/mapel/index') }}"
                        class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('mapel.*') ? 'bg-indigo-800 font-semibold text-white' : 'text-indigo-200 hover:text-white hover:bg-indigo-600' }}">
                        Data Mapel
                    </a>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <span class="hidden sm:inline text-xs text-indigo-200">
                    Halo, <strong class="text-white">{{ session('user')['nama'] ?? 'Admin' }}</strong>
                </span>
                <form action="" method="POST">
                    @csrf
                    <button type="submit"
                        class="bg-rose-500 hover:bg-rose-600 text-white text-xs font-semibold px-3 py-1.5 rounded-md transition cursor-pointer">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="max-w-5xl mx-auto px-4 pb-12 space-y-6">
        @if (session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-lg text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>

</html>