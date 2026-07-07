<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::latest()->paginate(10);
        return view('admin.produk.index', compact('produks'));
    }

    public function create()
    {
        return view('admin.produk.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_produk'  => ['required', 'string', 'max:50', 'unique:produks,kode_produk'],
            'nama_produk'  => ['required', 'string', 'max:255'],
            'deskripsi'    => ['nullable', 'string'],
            'harga'        => ['required', 'numeric', 'min:0'],
            'stok'         => ['required', 'integer', 'min:0'],
        ]);

        Produk::create($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        return view('admin.produk.edit', compact('produk'));
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $request->validate([
            'kode_produk'  => ['required', 'string', 'max:50', 'unique:produks,kode_produk,' . $produk->id],
            'nama_produk'  => ['required', 'string', 'max:255'],
            'deskripsi'    => ['nullable', 'string'],
            'harga'        => ['required', 'numeric', 'min:0'],
            'stok'         => ['required', 'integer', 'min:0'],
        ]);

        $produk->update($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();
        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}
