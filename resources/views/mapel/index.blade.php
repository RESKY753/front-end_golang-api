@extends('layout.app')

@section('title', 'Data Mapel - SIAKAD Sekolah')

@section('content')
    <!-- Header -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Manajemen Mata Pelajaran</h1>
            <p class="text-sm text-slate-500 mt-1">Daftar mata pelajaran yang diujikan di sekolah</p>
        </div>
        <span class="bg-indigo-50 text-indigo-700 text-xs font-semibold px-3 py-1.5 rounded-full">
            Total: {{ count($mapel) }} Mapel
        </span>
    </div>

    <!-- Form Tambah Mapel -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
        <h2 class="text-lg font-semibold mb-4">Tambah Mata Pelajaran</h2>
        <form action="{{ route('mapel.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            @csrf
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Mata Pelajaran</label>
                <input type="text" name="nama_mapel" placeholder="Contoh: Pemrograman Web & Perangkat Bergerak" required
                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div>
                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg text-sm transition cursor-pointer">
                    + Tambah Mapel
                </button>
            </div>
        </form>
    </div>

    <!-- Tabel Mapel -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 font-semibold">
                    <tr>
                        <th class="py-3.5 px-4 w-16">No</th>
                        <th class="py-3.5 px-4">Nama Mata Pelajaran</th>
                        <th class="py-3.5 px-4 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    @forelse ($mapel as $index => $item)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3 px-4 text-slate-500">{{ $index + 1 }}</td>
                            <td class="py-3 px-4 font-medium text-slate-900">{{ $item['nama_mapel'] }}</td>
                            <td class="py-3 px-4 text-center">
                                <form action="{{ url('/mapel/destroy', $item['id']) }}" method="POST"
                                    onsubmit="return confirm('Hapus mata pelajaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="text-rose-600 hover:text-rose-800 hover:bg-rose-50 px-3 py-1 rounded-md text-xs font-medium transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-8 text-center text-slate-400">
                                Belum ada data mata pelajaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection