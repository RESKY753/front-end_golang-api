@extends('layout.app')

@section('title', 'Data Nilai - SIAKAD Sekolah')

@section('content')
    <!-- Header Card -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Sistem Nilai Akademik</h1>
            <p class="text-sm text-slate-500 mt-1">Frontend Laravel + Backend Golang REST API</p>
        </div>
        <span class="bg-emerald-100 text-emerald-700 text-xs font-semibold px-3 py-1.5 rounded-full">
            API Terhubung
        </span>
    </div>

    <!-- Card Form Input Nilai -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
        <h2 class="text-lg font-semibold mb-4">Input Nilai Baru</h2>

        <form action="{{ route('nilai.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Siswa</label>
                <select name="siswa_id" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Pilih Siswa --</option>
                    @foreach ($siswa as $s)
                        <option value="{{ $s['id'] }}">{{ $s['nama_siswa'] }} ({{ $s['kelas'] }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Mata Pelajaran</label>
                <select name="mapel_id" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Pilih Mapel --</option>
                    @foreach ($mapel as $m)
                        <option value="{{ $m['id'] }}">{{ $m['nama_mapel'] }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nilai (0 - 100)</label>
                <input type="number" name="nilai" min="0" max="100" placeholder="Contoh: 90" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg text-sm transition cursor-pointer">
                    + Simpan Nilai
                </button>
            </div>
        </form>
    </div>

    <!-- Card Tabel Daftar Nilai -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 font-semibold">
                    <tr>
                        <th class="py-3.5 px-4">No</th>
                        <th class="py-3.5 px-4">Nama Siswa</th>
                        <th class="py-3.5 px-4">Kelas</th>
                        <th class="py-3.5 px-4">Mata Pelajaran</th>
                        <th class="py-3.5 px-4 text-center">Nilai</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    @forelse ($nilai as $index => $item)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3 px-4 text-slate-500">{{ $index + 1 }}</td>
                            <td class="py-3 px-4 font-medium text-slate-900">
                                {{ $item['siswa']['nama_siswa'] ?? '-' }}
                            </td>
                            <td class="py-3 px-4 text-slate-600">{{ $item['siswa']['kelas'] ?? '-' }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $item['mapel']['nama_mapel'] ?? '-' }}</td>
                            <td class="py-3 px-4 text-center">
                                <span
                                    class="px-2.5 py-1 rounded-md font-bold text-xs {{ $item['nilai'] >= 75 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    {{ $item['nilai'] }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ url('nilai/edit/' . $item['id']) }}"
                                        class="text-amber-600 hover:text-amber-800 hover:bg-amber-50 px-3 py-1 rounded-md text-xs font-medium transition">
                                        Edit
                                    </a>

                                    <form action="{{ route('nilai.destroy', $item['id']) }}" method="POST"
                                        onsubmit="return confirm('Hapus data nilai ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-rose-600 hover:text-rose-800 hover:bg-rose-50 px-3 py-1 rounded-md text-xs font-medium transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">
                                Belum ada data nilai. Silakan tambahkan melalui form di atas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection