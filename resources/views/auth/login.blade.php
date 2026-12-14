<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIAKAD Sekolah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">

    <div
        class="max-w-4xl w-full bg-white rounded-2xl shadow-lg overflow-hidden grid grid-cols-1 md:grid-cols-2 border border-slate-200">

        <!-- Sisi Kiri: Branding Sekolah -->
        <div class="bg-indigo-700 text-white p-10 flex flex-col justify-between">
            <div>
                <span
                    class="bg-indigo-600 border border-indigo-400 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider">
                    Portal Akademik
                </span>
                <h1 class="text-3xl font-bold mt-4 leading-snug">Sistem Informasi Nilai Siswa</h1>
                <p class="text-indigo-200 text-sm mt-3 leading-relaxed">
                    Kelola data nilai mata pelajaran, rekapitulasi hasil belajar, dan administrasi akademik secara
                    terpusat.
                </p>
            </div>
            <div class="text-xs text-indigo-300 mt-8">
                &copy; 2026 SIAKAD Sekolah &bull; Powered by Golang API
            </div>
        </div>

        <!-- Sisi Kanan: Form Login -->
        <div class="p-10 flex flex-col justify-center">
            <h2 class="text-2xl font-bold text-slate-800">Selamat Datang</h2>
            <p class="text-sm text-slate-500 mt-1 mb-6">Silakan masuk menggunakan akun guru atau admin.</p>

            @if (session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-600 text-sm px-4 py-3 rounded-lg mb-4">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-600 text-sm px-4 py-3 rounded-lg mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <form action="" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Username</label>
                    <input type="text" name="username" placeholder="Masukkan username" required autofocus
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <input type="password" name="password" placeholder="••••••••" required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-4 rounded-lg text-sm transition shadow-sm cursor-pointer mt-2">
                    Masuk ke Dashboard
                </button>
            </form>
        </div>

    </div>

</body>

</html>