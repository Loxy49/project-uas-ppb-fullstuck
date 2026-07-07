<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemesanan;
use App\Models\Produk;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk    = Produk::count();
        $totalPesanan   = Pemesanan::count();
        $pesananMenunggu = Pemesanan::where('status', 'menunggu')->count();
        $pesananTerbaru  = Pemesanan::with('produk')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProduk', 'totalPesanan', 'pesananMenunggu', 'pesananTerbaru'
        ));
    }
}
