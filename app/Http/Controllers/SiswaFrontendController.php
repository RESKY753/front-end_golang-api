<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SiswaFrontendController extends Controller
{
    public function index()
    {
        $baseUrl = env('GOLANG_API_URL');

        // Menarik data nilai, siswa, dan mapel sekaligus dari Golang API

        $siswa = Http::withToken(session('api_token'))->get("{$baseUrl}/users")->json()['siswa'] ?? [];
        [];

        return view('siswa.index', compact('siswa'));
    }

    public function store(Request $request)
    {
        // 1. Pastikan token ada di session
        if (!session()->has('api_token')) {
            return redirect()->route('login');
        }

        // 2. Tembak POST /api/users/create (pakai 's' di users) sambil membawa token JWT
        $response = Http::withToken(session('api_token'))
            ->post(env('GOLANG_API_URL') . '/user/create', [
                'nama'     => $request->nama,
                'username' => $request->username,
                'password' => $request->password ?? $request->username, // Default password = username jika kosong
                'role'     => 'siswa',
                'kelas'    => $request->kelas,
            ]);

        // 3. Cek jika gagal (misal username duplikat atau 401)
        if ($response->failed()) {
            return back()->with('error', $response->json()['message'] ?? 'Gagal menambahkan siswa!');
        }

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }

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
        $token = session('api_token');

        // Menembak GET /api/nilai/edit/{$id} sambil membawa token JWT di header Authorization
        // ->json()['nilai'] mengambil isi key "nilai" dari respon JSON Golang; jika kosong diisi null
        $siswa = Http::withToken($token)->get("{$baseUrl}/user/edit/{$id}")->json()['siswa'] ?? null;

        // Mengecek apakah data nilai dengan ID tersebut benar-benar ditemukan
        if (! $siswa) {
            // Jika tidak ada (null), kembalikan ke halaman utama nilai dengan pesan error merah
            return redirect()->route('siswa.index')->with('error', 'Data siswa tidak ditemukan!');
        }

        // Mengirimkan ketiga variabel ($nilai, $siswa,$mapel) ke file resources/views/nilai/edit.blade.php
        return view('siswa.edit', compact('siswa'));
    }

    public function Update(Request $request, $id)
    {
        // Mengirim request PUT ke Golang API (/api/nilai/update/{$id}) beserta token JWT
        $response = Http::withToken(session('api_token'))->put(env('GOLANG_API_URL')."/user/update/{$id}", [
            // Mengubah (casting) input dari form HTML (string) menjadi stringeger agar cocok dengan struct Go
            'nama' => (string) $request->nama,
            'username' => (string) $request->username,
            'kelas' => (string) $request->kelas,
        ]);

        // Mengecek apakah Golang membalas dengan status error (400 / 401 / 500)
        if ($response->failed()) {
            // Kembali ke halaman edit sebelumnya sambil membawa pesan error dari JSON Golang
            return back()->with('error', $response->json()['message'] ?? 'Gagal memperbarui nilai!');
        }

        // Jika sukses (200 OK), arahkan ke halaman daftar nilai dengan notifikasi sukses hijau
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $response = Http::withToken(session('api_token'))
            ->delete(env('GOLANG_API_URL')."/siswa/delete/{$id}");

        // Jika Golang mengembalikan status 400 / 500 (gagal hapus)
        if ($response->failed()) {
            $pesanError = $response->json()['message'] ?? 'Data tidak dapat dihapus!';

            return redirect()->route('siswa.index')->with('error', $pesanError);
        }

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus!');
    }
}
