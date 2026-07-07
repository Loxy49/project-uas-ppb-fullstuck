<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $pemesanans = $request->user()
            ->pemesanans()
            ->with('produk')
            ->latest()
            ->paginate(10);

        return view('customer.riwayat', compact('pemesanans'));
    }
}
