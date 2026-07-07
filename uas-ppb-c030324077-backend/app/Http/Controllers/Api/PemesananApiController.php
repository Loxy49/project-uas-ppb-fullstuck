<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use Illuminate\Http\Request;

class PemesananApiController extends Controller
{
    // GET /api/pemesanan (auth:sanctum) - admin melihat semua pesanan
    public function index()
    {
        return response()->json(Pemesanan::with('produk')->latest()->get());
    }

    // POST /api/pemesanan - dipanggil dari Flutter saat pelanggan memesan
    // Bisa dipanggil tanpa login (tamu) ATAU dengan Bearer token (pelanggan login)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'produk_id'      => 'required|exists:produks,id',
            'nama_lengkap'   => 'required|string|max:255',
            'email'          => 'required|email|max:255',
            'no_handphone'   => 'required|string|max:20',
            'alamat_lengkap' => 'required|string',
            'kota'           => 'required|string|max:100',
            'kode_pos'       => 'required|string|max:10',
        ]);

        // Coba deteksi pelanggan yang sedang login lewat Bearer token (opsional)
        $user = null;
        if ($token = $request->bearerToken()) {
            $accessToken = \Laravel\Sanctum\PersonalAccessToken::findToken($token);
            $user = $accessToken?->tokenable;
        }
        $validated['user_id'] = $user?->id;

        $pemesanan = Pemesanan::create($validated);

        return response()->json($pemesanan->load('produk'), 201);
    }

    // GET /api/pemesanan/riwayat (auth:sanctum) - pelanggan melihat pesanan miliknya sendiri
    public function riwayat(Request $request)
    {
        $pemesanans = Pemesanan::with('produk')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json($pemesanans);
    }

    // PATCH /api/pemesanan/{pemesanan}/status (auth:sanctum) - admin ubah status
    public function updateStatus(Request $request, Pemesanan $pemesanan)
    {
        $validated = $request->validate([
            'status' => 'required|in:menunggu,diproses,dikirim,selesai,dibatalkan',
        ]);

        $pemesanan->update($validated);

        return response()->json($pemesanan);
    }
}
