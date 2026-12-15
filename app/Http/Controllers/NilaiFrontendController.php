<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
class NilaiFrontendController extends Controller
{
    public function index()
    {
        $baseUrl = env('GOLANG_API_URL');
         $token   = session('api_token');

        // Menarik data nilai, siswa, dan mapel sekaligus dari Golang API
        $nilai = Http::withToken($token)->get("{$baseUrl}/nilai")->json()['nilai'] ?? [];
        $siswa = Http::withToken($token)->get("{$baseUrl}/users")->json()['siswa'] ?? [];
        $mapel = Http::withToken($token)->get("{$baseUrl}/mapel")->json()['mapel'] ?? [];

        return view('nilai.index', compact('nilai', 'siswa', 'mapel'));
    }

    // Halaman khusus Siswa untuk melihat daftar nilainya sendiri (read-only)
    public function nilaiSaya()
    {
        // Cek apakah user sudah login
        if (!session()->has('api_token')) {
            return redirect()->route('login');
        }

        $baseUrl = env('GOLANG_API_URL');
        $token   = session('api_token');
        // Mengambil ID user yang sedang login dari session
        $userId  = session('user')['id'];

        // Menembak GET /api/nilai?user_id={id} sambil membawa token JWT
        $nilai = Http::withToken($token)->get("{$baseUrl}/nilaisaya", [
            'user_id' => $userId,
        ])->json()['nilai'] ?? [];

        // Kirim data nilai khusus siswa tersebut ke view siswa/nilai.blade.php
        return view('siswa.nilai', compact('nilai'));
    }

    public function store(Request $request)
    {
        $baseUrl = env('GOLANG_API_URL');
        $token = session('api_token');

        // Kirim data JSON ke Golang API (wajib cast ke int agar cocok dengan struct Go)
        Http::withToken($token)->post("{$baseUrl}/nilai/create", [
            'siswa_id' => (int) $request->siswa_id,
            'mapel_id' => (int) $request->mapel_id,
            'nilai'    => (int) $request->nilai,
        ]);

        return redirect()->route('nilai.index')->with('success', 'Nilai berhasil ditambahkan!');
    }

   // Menerima parameter $id dari URL (misal: /nilai/5/edit ->$id = 5)
    public function edit($id)
    {
        // // Mengecek apakah user sudah login (punya 'api_token' di session Laravel)
        // if (!session()->has('api_token')) {
        //     // Jika belum login, paksa pindah ke halaman login
        //     return redirect()->route('login');
        // }

        // Mengambil alamat dasar API Golang dari file .env (http://127.0.0.1:8080/api)
        $baseUrl = env('GOLANG_API_URL');
        // Mengambil token JWT milik user yang sedang login dari session
        $token   = session('api_token');

        // Menembak GET /api/nilai/edit/{$id} sambil membawa token JWT di header Authorization
        // ->json()['nilai'] mengambil isi key "nilai" dari respon JSON Golang; jika kosong diisi null
        $nilai = Http::withToken($token)->get("{$baseUrl}/nilai/edit/{$id}")->json()['nilai'] ?? null;

        // Mengecek apakah data nilai dengan ID tersebut benar-benar ditemukan
        if (!$nilai) {
            // Jika tidak ada (null), kembalikan ke halaman utama nilai dengan pesan error merah
            return redirect()->route('nilai.index')->with('error', 'Data nilai tidak ditemukan!');
        }

        // Mengambil SEMUA daftar siswa dari GET /api/siswa untuk mengisi pilihan dropdown <select>
        $siswa = Http::withToken($token)->get("{$baseUrl}/users")->json()['siswa'] ?? [];
        // Mengambil SEMUA daftar mapel dari GET /api/mapel untuk mengisi pilihan dropdown <select>
        $mapel = Http::withToken($token)->get("{$baseUrl}/mapel")->json()['mapel'] ?? [];

        // Mengirimkan ketiga variabel ($nilai, $siswa,$mapel) ke file resources/views/nilai/edit.blade.php
        return view('nilai.edit', compact('nilai', 'siswa', 'mapel'));
    }

    // Menerima data kiriman form ($request) dan$id data yang akan diubah
    public function update(Request $request,$id)
    {
        // Mengirim request PUT ke Golang API (/api/nilai/update/{$id}) beserta token JWT
        $response = Http::withToken(session('api_token'))->put(env('GOLANG_API_URL') . "/nilai/update/{$id}", [
            // Mengubah (casting) input dari form HTML (string) menjadi integer agar cocok dengan struct Go
            'siswa_id' => (int) $request->siswa_id,
            'mapel_id' => (int) $request->mapel_id,
            'nilai'    => (int) $request->nilai,
        ]);

        // Mengecek apakah Golang membalas dengan status error (400 / 401 / 500)
        if ($response->failed()) {
            // Kembali ke halaman edit sebelumnya sambil membawa pesan error dari JSON Golang
            return back()->with('error', $response->json()['message'] ?? 'Gagal memperbarui nilai!');
        }

        // Jika sukses (200 OK), arahkan ke halaman daftar nilai dengan notifikasi sukses hijau
        return redirect()->route('nilai.index')->with('success', 'Data nilai berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $baseUrl = env('GOLANG_API_URL');

        $token = session('api_token');
        // Catatan: pastikan fungsi Delete di nilaicontroller.go membaca c.Param("id")
        Http::withToken($token)->delete("{$baseUrl}/nilai/delete/{$id}");

        return redirect()->route('nilai.index')->with('success', 'Nilai berhasil dihapus!');
    }
}
