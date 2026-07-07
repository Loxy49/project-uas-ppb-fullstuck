<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produk;

class ProdukApiController extends Controller
{
    // GET /api/produk - dipanggil Flutter untuk menampilkan daftar produk
    public function index()
    {
        return response()->json(Produk::orderBy('nama_produk')->get());
    }
}
