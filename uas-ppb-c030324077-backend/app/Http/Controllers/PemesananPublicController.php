<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Produk;
use Illuminate\Http\Request;

class PemesananPublicController extends Controller
{
    public function create(Request $request)
    {
        $produks = Produk::orderBy('nama_produk')->get();
        $user = $request->user();
        return view('pemesanan.create', compact('produks', 'user'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap'   => ['required', 'string', 'max:255'],
            'email'          => ['required', 'email', 'max:255'],
            'no_handphone'   => ['required', 'string', 'max:20'],
            'alamat_lengkap' => ['required', 'string'],
            'kota'           => ['required', 'string', 'max:100'],
            'kode_pos'       => ['required', 'string', 'max:10'],
            'produk_id'      => ['required', 'exists:produks,id'],
        ]);

        $data['status']  = 'menunggu';
        $data['user_id'] = $request->user()?->id;

        $pemesanan = Pemesanan::create($data);

        return redirect()
            ->route('pemesanan.success', $pemesanan->id)
            ->with('success', 'Pesanan kamu berhasil dikirim!');
    }

    public function success(Pemesanan $pemesanan)
    {
        $pemesanan->load('produk');
        return view('pemesanan.success', compact('pemesanan'));
    }
}
