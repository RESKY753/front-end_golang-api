<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Judul halaman dinamis dari masing-masing view --}}
    <title>@yield('title', 'SIAKAD Sekolah')</title>
    {{-- Memuat Tailwind CSS langsung via CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 text-slate-800 min-h-screen">

    {{-- Navbar hanya ditampilkan jika user sudah login (memiliki data 'user' di session) --}}
    @if (session()->has('user'))
        <nav class="bg-white border-b border-slate-200 shadow-sm mb-6">
            <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">

                {{-- Bagian Kiri: Logo & Menu Navigasi Berdasarkan Role --}}
                <div class="flex items-center gap-6">
                    <span class="font-bold text-lg text-indigo-600">SIAKAD</span>

                    {{-- Jika role adalah 'guru', tampilkan menu lengkap CRUD --}}
                    @if (session('user')['role'] === 'guru')
                        <a href="{{ route('nilai.index') }}"
                            class="text-sm font-medium text-slate-600 hover:text-indigo-600">Data Nilai</a>
                        <a href="{{ route('siswa.index') }}"
                            class="text-sm font-medium text-slate-600 hover:text-indigo-600">Data Siswa</a>
                        <a href="{{ route('mapel.index') }}"
                            class="text-sm font-medium text-slate-600 hover:text-indigo-600">Data Mapel</a>
                    @else
                        {{-- Jika role adalah 'siswa', tampilkan menu khusus Nilai Saya --}}
                        <a href="{{ route('siswa.nilai') }}"
                            class="text-sm font-medium text-slate-600 hover:text-indigo-600">Nilai Saya</a>
                    @endif
                </div>

                {{-- Bagian Kanan: Info Nama/Role User & Tombol Logout --}}
                <div class="flex items-center gap-4">
                    {{-- Menampilkan nama user yang sedang login beserta badge rolenya --}}
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-semibold text-slate-800">{{ session('user')['nama'] }}</p>
                        <p class="text-[11px] uppercase tracking-wider text-slate-400">{{ session('user')['role'] }}</p>
                    </div>

                    {{-- Tombol Logout wajib dibungkus <form method="POST"> karena route('logout') memakai POST --}}
                        <form action="{{ route('logout') }}" method="POST"
                            onsubmit="return confirm('Yakin ingin keluar dari aplikasi?')">
                            {{-- Token keamanan CSRF wajib untuk setiap form POST di Laravel --}}
                            @csrf
                            <button type="submit"
                                class="bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-xs font-semibold px-3 py-2 rounded-lg transition cursor-pointer">
                                Logout
                            </button>
                        </form>
                </div>

            </div>
        </nav>
    @endif

    {{-- Wadah konten utama dari setiap halaman (@section('content')) --}}
    <main class="max-w-6xl mx-auto px-4 pb-10 space-y-6">
        {{-- Mengecek apakah ada flash message 'success' dari ->with('success', '...') di controller --}}
        @if (session('success'))
            {{-- Kotak notifikasi hijau dengan sudut membulat (rounded-xl) dan garis tepi lembut --}}
            <div id="alert-success"
                class="mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2">
                    {{-- Badge tanda centang --}}
                    <span class="font-bold text-emerald-600">&#10003;</span>
                    {{-- Menampilkan isi teks pesan sukses dari session --}}
                    <span>{{ session('success') }}</span>
                </div>
                {{-- Tombol tutup manual (X) menggunakan JavaScript inline --}}
                <button type="button" onclick="document.getElementById('alert-success').remove()"
                    class="text-emerald-600 hover:text-emerald-800 font-bold text-base leading-none cursor-pointer">
                    &times;
                </button>
            </div>
        @endif
        
        {{-- Mengecek apakah ada flash message 'error' dari ->with('error', '...') di controller --}}
        @if (session('error'))
            {{-- Kotak notifikasi merah untuk pesan gagal (misal: username duplikat atau gagal hapus karena relasi nilai) --}}
            <div id="alert-error"
                class="mb-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2">
                    {{-- Badge tanda seru --}}
                    <span class="font-bold text-rose-600">&#9888;</span>
                    {{-- Menampilkan isi teks pesan error dari session --}}
                    <span>{{ session('error') }}</span>
                </div>
                {{-- Tombol tutup manual (X) --}}
                <button type="button" onclick="document.getElementById('alert-error').remove()"
                    class="text-rose-600 hover:text-rose-800 font-bold text-base leading-none cursor-pointer">
                    &times;
                </button>
            </div>
        @endif
        @yield('content')
        
    </main>

</body>

</html>