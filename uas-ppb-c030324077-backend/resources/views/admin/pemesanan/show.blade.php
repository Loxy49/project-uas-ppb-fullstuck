@extends('admin.layout')

@section('title', 'Detail Pesanan')

@section('content')
<div class="bg-white rounded-lg shadow p-6 max-w-2xl">
    <dl class="divide-y">
        <div class="py-2 grid grid-cols-3"><dt class="text-slate-500">Nama Lengkap</dt><dd class="col-span-2">{{ $pemesanan->nama_lengkap }}</dd></div>
        <div class="py-2 grid grid-cols-3"><dt class="text-slate-500">Email</dt><dd class="col-span-2">{{ $pemesanan->email }}</dd></div>
        <div class="py-2 grid grid-cols-3"><dt class="text-slate-500">No. Handphone</dt><dd class="col-span-2">{{ $pemesanan->no_handphone }}</dd></div>
        <div class="py-2 grid grid-cols-3"><dt class="text-slate-500">Alamat Lengkap</dt><dd class="col-span-2">{{ $pemesanan->alamat_lengkap }}</dd></div>
        <div class="py-2 grid grid-cols-3"><dt class="text-slate-500">Kota</dt><dd class="col-span-2">{{ $pemesanan->kota }}</dd></div>
        <div class="py-2 grid grid-cols-3"><dt class="text-slate-500">Kode Pos</dt><dd class="col-span-2">{{ $pemesanan->kode_pos }}</dd></div>
        <div class="py-2 grid grid-cols-3"><dt class="text-slate-500">Produk</dt><dd class="col-span-2">{{ $pemesanan->produk->nama_produk }} ({{ $pemesanan->produk->kode_produk }})</dd></div>
        <div class="py-2 grid grid-cols-3"><dt class="text-slate-500">Tanggal Pesan</dt><dd class="col-span-2">{{ $pemesanan->created_at->format('d M Y H:i') }}</dd></div>
    </dl>

    <form method="POST" action="{{ route('admin.pemesanan.updateStatus', $pemesanan) }}" class="mt-6 flex items-end gap-3">
        @csrf
        @method('PATCH')
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Ubah Status</label>
            <select name="status" class="rounded border-gray-300 px-3 py-2 border text-sm">
                @foreach (['menunggu', 'diproses', 'dikirim', 'selesai', 'dibatalkan'] as $s)
                    <option value="{{ $s }}" @selected($pemesanan->status === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <button class="app-btn-primary">Simpan</button>
    </form>

    <a href="{{ route('admin.pemesanan.index') }}" class="inline-block mt-6 text-sm text-slate-500 hover:underline">
        &larr; Kembali ke daftar pesanan
    </a>
</div>
@endsection
