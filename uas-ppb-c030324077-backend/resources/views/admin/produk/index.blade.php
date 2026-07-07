@extends('admin.layout')

@section('title', 'Data Produk')

@section('content')
<div class="flex justify-end mb-4">
    <a href="{{ route('admin.produk.create') }}"
       class="app-btn-primary">
        + Tambah Produk
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600 text-left">
            <tr>
                <th class="px-5 py-2">Kode</th>
                <th class="px-5 py-2">Nama Produk</th>
                <th class="px-5 py-2">Harga</th>
                <th class="px-5 py-2">Stok</th>
                <th class="px-5 py-2 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produks as $produk)
                <tr class="border-t">
                    <td class="px-5 py-2 font-medium">{{ $produk->kode_produk }}</td>
                    <td class="px-5 py-2">{{ $produk->nama_produk }}</td>
                    <td class="px-5 py-2">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                    <td class="px-5 py-2">{{ $produk->stok }}</td>
                    <td class="px-5 py-2 text-right space-x-2">
                        <a href="{{ route('admin.produk.edit', $produk) }}"
                           class="text-blue-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.produk.destroy', $produk) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus produk ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-4 text-center text-slate-400">Belum ada produk.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $produks->links() }}
</div>
@endsection
