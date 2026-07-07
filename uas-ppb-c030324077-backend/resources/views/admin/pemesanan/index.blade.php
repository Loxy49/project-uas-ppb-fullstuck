@extends('admin.layout')

@section('title', 'Daftar Pesanan')

@section('content')
<form method="GET" class="flex gap-2 mb-4">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama/email..."
           class="rounded border-gray-300 px-3 py-2 border text-sm w-64">
    <select name="status" class="rounded border-gray-300 px-3 py-2 border text-sm">
        <option value="">Semua Status</option>
        @foreach (['menunggu', 'diproses', 'dikirim', 'selesai', 'dibatalkan'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <button class="app-btn-primary">Filter</button>
</form>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600 text-left">
            <tr>
                <th class="px-5 py-2">Nama</th>
                <th class="px-5 py-2">Produk</th>
                <th class="px-5 py-2">Kota</th>
                <th class="px-5 py-2">Status</th>
                <th class="px-5 py-2">Tanggal</th>
                <th class="px-5 py-2 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pemesanans as $p)
                <tr class="border-t">
                    <td class="px-5 py-2">{{ $p->nama_lengkap }}</td>
                    <td class="px-5 py-2">{{ $p->produk->nama_produk ?? '-' }}</td>
                    <td class="px-5 py-2">{{ $p->kota }}</td>
                    <td class="px-5 py-2 capitalize">{{ $p->status }}</td>
                    <td class="px-5 py-2">{{ $p->created_at->format('d M Y H:i') }}</td>
                    <td class="px-5 py-2 text-right">
                        <a href="{{ route('admin.pemesanan.show', $p) }}" class="text-blue-600 hover:underline">Detail</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-5 py-4 text-center text-slate-400">Belum ada pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $pemesanans->links() }}
</div>
@endsection
