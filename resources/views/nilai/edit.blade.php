@extends('layout.app')

@section('title', 'Edit Nilai - SIAKAD Sekolah')

@section('content')
    <!-- Header Card -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Edit Data Nilai</h1>
            <p class="text-sm text-slate-500 mt-1">Perbarui nilai mata pelajaran siswa</p>
        </div>
        <a href="{{ route('nilai.index') }}"
            class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold px-4 py-2 rounded-lg transition">
            &larr; Kembali
        </a>
    </div>

    <!-- Card Form Edit Nilai -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
        <h2 class="text-lg font-semibold mb-4">Form Perubahan Nilai</h2>

        <!-- HTML wajib method="POST", lalu spoof dengan @method('PUT') dan sertakan ID -->
        <form action="{{ url('/nilai/update', $nilai['id']) }}" method="POST"
            class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            @csrf
            @method('PUT')

            <!-- Dropdown Siswa (Auto-selected data lama) -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Siswa</label>
                <select name="siswa_id" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Pilih Siswa --</option>
                    @foreach ($siswa as $s)
                        <option value="{{ $s['id'] }}" {{ $s['id'] == $nilai['siswa_id'] ? 'selected' : '' }}>
                            {{ $s['nama_siswa'] }} ({{ $s['kelas'] }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Dropdown Mapel (Auto-selected data lama) -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Mata Pelajaran</label>
                <select name="mapel_id" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Pilih Mapel --</option>
                    @foreach ($mapel as $m)
                        <option value="{{ $m['id'] }}" {{ $m['id'] == $nilai['mapel_id'] ? 'selected' : '' }}>
                            {{ $m['nama_mapel'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Input Nilai (Terisi value lama) -->
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nilai (0 - 100)</label>
                <input type="number" name="nilai" min="0" max="100" value="{{ $nilai['nilai'] }}" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <!-- Tombol Update -->
            <div>
                <button type="submit"
                    class="w-full bg-amber-500 hover:bg-amber-600 text-white font-medium py-2 px-4 rounded-lg text-sm transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection