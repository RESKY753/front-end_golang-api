<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthFrontendController extends Controller
{
    // Menampilkan halaman form login
    public function showLogin()
    {
        // Jika user sudah punya token di session, langsung arahkan sesuai rolenya
        if (session()->has('api_token')) {
            return session('user')['role'] === 'guru'
                ? redirect()->route('nilai.index')
                : redirect()->route('siswa.nilai');
        }

        return view('auth.login');
    }

    // Memproses form login dengan mengirim username & password ke API Golang
    public function login(Request $request)
    {
        // Validasi input form di sisi Laravel sebelum dikirim ke Golang
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Mengirim POST request ke endpoint /api/login milik Golang
        $response = Http::post(env('GOLANG_API_URL') . '/login', [
            'username' => $request->username,
            'password' => $request->password,
        ]);

        // Jika Golang membalas status error (401 Unauthorized / 400 Bad Request)
        if ($response->failed()) {
            // Kembalikan ke form login sambil membawa pesan error dari Golang
            return back()->with('error', $response->json()['message'] ?? 'Username atau password salah!');
        }

        // Ambil data JSON balasan dari Golang (berisi 'token' dan 'user')
        $data = $response->json();

        // Simpan token JWT dan data profil user ke dalam session Laravel
        session([
            'api_token' => $data['token'],
            'user'      => $data['user'],
        ]);

        // Arahkan halaman tujuan berdasarkan role user yang login
        if ($data['user']['role'] === 'guru') {
            return redirect()->route('nilai.index')->with('success', 'Selamat datang, ' . $data['user']['nama']);
        }

        return redirect()->route('siswa.nilai')->with('success', 'Halo, ' . $data['user']['nama']);
    }

    // Menghapus token dan data user dari session saat tombol Logout ditekan
   // Method untuk memproses permintaan keluar (logout) dari aplikasi
    public function logout(Request $request)
    {
        // Menghapus data 'api_token' dan profil 'user' dari penyimpanan session Laravel
        session()->forget(['api_token', 'user']);

        // Menghancurkan seluruh data session lama agar benar-benar bersih & aman dari pembajakan sesi
        $request->session()->invalidate();

        // Membuat ulang token CSRF baru untuk keamanan form login berikutnya
        $request->session()->regenerateToken();

        // Mengarahkan user kembali ke halaman login sambil membawa pesan sukses berwarna hijau
        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }
}