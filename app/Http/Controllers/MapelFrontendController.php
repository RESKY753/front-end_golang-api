<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MapelFrontendController extends Controller
{ public function index()
    {
        $baseUrl = env('GOLANG_API_URL');

        // Menarik data nilai, siswa, dan mapel sekaligus dari Golang API
        $mapel = Http::get("{$baseUrl}/mapel")->json()['mapel'] ?? [];

        return view('mapel.index', compact('mapel'));
    }

    public function store(Request $request)
    {
        $baseUrl = env('GOLANG_API_URL');

        // Kirim data JSON ke Golang API (wajib cast ke int agar cocok dengan struct Go)
        Http::post("{$baseUrl}/mapel/create", [

            'nama_mapel'    => (string) $request->nama_mapel,
        ]);

        return redirect()->route('mapel.index')->with('success', 'mapel berhasil ditambahkan!');
    }

    public function destroy($id)
     {
        $response = Http::withToken(session('api_token'))
            ->delete(env('GOLANG_API_URL') . "/mapel/delete/{$id}");

        // Jika Golang mengembalikan status 400 / 500 (gagal hapus)
        if ($response->failed()) {
            $pesanError = $response->json()['message'] ?? 'Data tidak dapat dihapus!';
            return redirect()->route('mapel.index')->with('error', $pesanError);
        }

        return redirect()->route('mapel.index')->with('success', 'Data mapel berhasil dihapus!');
    }
}
