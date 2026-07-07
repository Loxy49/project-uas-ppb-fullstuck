<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $produks = [
            ['kode_produk' => 'DC 001', 'nama_produk' => 'Produk DC 001', 'deskripsi' => 'Deskripsi produk DC 001', 'harga' => 150000, 'stok' => 50],
            ['kode_produk' => 'DC 002', 'nama_produk' => 'Produk DC 002', 'deskripsi' => 'Deskripsi produk DC 002', 'harga' => 200000, 'stok' => 30],
            ['kode_produk' => 'DC 003', 'nama_produk' => 'Produk DC 003', 'deskripsi' => 'Deskripsi produk DC 003', 'harga' => 175000, 'stok' => 40],
        ];

        foreach ($produks as $produk) {
            Produk::updateOrCreate(['kode_produk' => $produk['kode_produk']], $produk);
        }
    }
}
