@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-lg shadow p-5">
        <p class="text-sm text-slate-500">Total Produk</p>
        <p class="text-3xl font-bold text-slate-800 mt-1">{{ $totalProduk }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-5">
        <p class="text-sm text-slate-500">Total Pesanan</p>
        <p class="text-3xl font-bold text-slate-800 mt-1">{{ $totalPesanan }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-5">
        <p class="text-sm text-slate-500">Pesanan Menunggu</p>
        <p class="text-3xl font-bold text-amber-600 mt-1">{{ $pesananMenunggu }}</p>
    </div>
</div>

<div class="bg-white rounded-lg shadow">
    <div class="px-5 py-4 border-b font-medium text-slate-700">Pesanan Terbaru</div>
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600 text-left">
            <tr>
                <th class="px-5 py-2">Nama</th>
                <th class="px-5 py-2">Produk</th>
                <th class="px-5 py-2">Status</th>
                <th class="px-5 py-2">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pesananTerbaru as $p)
                <tr class="border-t">
                    <td class="px-5 py-2">{{ $p->nama_lengkap }}</td>
                    <td class="px-5 py-2">{{ $p->produk->nama_produk ?? '-' }}</td>
                    <td class="px-5 py-2 capitalize">{{ $p->status }}</td>
                    <td class="px-5 py-2">{{ $p->created_at->format('d M Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-5 py-4 text-center text-slate-400">Belum ada pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
