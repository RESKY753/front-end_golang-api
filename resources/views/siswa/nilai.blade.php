@extends('layout.app')

@section('title', 'Nilai Saya - SIAKAD Sekolah')

@section('content')
    {{-- Header info siswa yang sedang login --}}
    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Daftar Nilai Saya</h1>
            <p class="text-sm text-slate-500 mt-1">
                {{ session('user')['nama'] }} — Kelas {{ session('user')['kelas'] ?? '-' }}
            </p>
        </div>
    </div>

    {{-- Tabel nilai khusus siswa (tanpa tombol edit/hapus) --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-600">
                    <th class="py-3 px-4">No</th>
                    <th class="py-3 px-4">Mata Pelajaran</th>
                    <th class="py-3 px-4">Nilai</th>
                    <th class="py-3 px-4">Predikat</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-sm">
                @forelse ($nilai as $index => $item)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3 px-4">{{ $index + 1 }}</td>
                        <td class="py-3 px-4 font-medium text-slate-800">{{ $item['mapel']['nama_mapel'] ?? '-' }}</td>
                        <td class="py-3 px-4 font-bold text-indigo-600">{{ $item['nilai'] }}</td>
                        <td class="py-3 px-4">
                            {{-- Menentukan predikat sederhana berdasarkan angka nilai --}}
                            @if ($item['nilai'] >= 85)
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-emerald-100 text-emerald-700">Sangat
                                    Baik</span>
                            @elseif ($item['nilai'] >= 75)
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">Baik</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-700">Perlu
                                    Bimbingan</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-6 text-center text-slate-500">Belum ada data nilai yang diinput oleh guru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection