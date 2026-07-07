@extends('layouts.public')

@section('title', 'Pesanan Berhasil')

@section('content')
<div class="app-card p-10 text-center">
    <div class="auth-icon-circle mb-4">
        <span class="text-3xl">✅</span>
    </div>
    <h1 class="text-2xl font-bold mb-2">Pesanan Berhasil Dikirim!</h1>
    <p class="text-slate-500 mb-6">
        Terima kasih, <span class="font-semibold text-slate-700">{{ $pemesanan->nama_lengkap }}</span>.
        Pesananmu untuk produk <span class="font-semibold text-slate-700">{{ $pemesanan->produk->nama_produk }}</span>
        sedang menunggu diproses admin.
    </p>
    <a href="{{ route('pemesanan.create') }}" class="app-btn-primary inline-flex">Pesan Produk Lain</a>
</div>
@endsection
