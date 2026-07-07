@extends('layouts.public')

@section('title', 'Riwayat Pesanan')

@section('content')
<h1 class="text-2xl font-bold mb-1">Riwayat Pesanan</h1>
<p class="text-slate-500 mb-6 text-sm">Semua pesanan yang pernah kamu buat dengan akun ini.</p>

<div class="space-y-3">
    @forelse ($pemesanans as $p)
        <div class="app-card p-5 flex items-center justify-between">
            <div>
                <p class="font-semibold">{{ $p->produk->nama_produk ?? '-' }}</p>
                <p class="text-sm text-slate-500">{{ $p->kota }} · {{ $p->created_at->format('d M Y, H:i') }}</p>
            </div>
            <span class="badge-status badge-{{ $p->status }}">{{ $p->status }}</span>
        </div>
    @empty
        <div class="app-card p-8 text-center text-slate-400">
            Kamu belum pernah memesan produk apa pun.
            <a href="{{ route('pemesanan.create') }}" class="text-blue-700 font-medium hover:underline">Pesan sekarang</a>
        </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $pemesanans->links() }}
</div>
@endsection
