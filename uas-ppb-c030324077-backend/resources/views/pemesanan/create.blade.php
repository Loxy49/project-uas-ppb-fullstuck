@extends('layouts.public')

@section('title', 'Pesan Produk')

@section('content')
<div class="app-card p-8">
    <h1 class="text-2xl font-bold mb-1">Pesan Produk</h1>
    <p class="text-slate-500 mb-6 text-sm">Isi data di bawah untuk memesan produk pilihanmu.</p>

    @if ($errors->any())
        <div class="mb-5 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('pemesanan.store') }}" class="space-y-5">
        @csrf

        <div>
            <label class="app-label">Nama Lengkap*</label>
            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $user->name ?? '') }}" required class="app-input">
        </div>

        <div>
            <label class="app-label">Email*</label>
            <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required class="app-input">
        </div>

        <div>
            <label class="app-label">Nomor Handphone*</label>
            <input type="text" name="no_handphone" value="{{ old('no_handphone') }}" required class="app-input">
        </div>

        <div>
            <label class="app-label">Alamat Lengkap*</label>
            <input type="text" name="alamat_lengkap" value="{{ old('alamat_lengkap') }}" required class="app-input">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="app-label">Kota*</label>
                <input type="text" name="kota" value="{{ old('kota') }}" required class="app-input">
            </div>
            <div>
                <label class="app-label">Kode Pos*</label>
                <input type="text" name="kode_pos" value="{{ old('kode_pos') }}" required class="app-input">
            </div>
        </div>

        <div>
            <label class="app-label">Kode Produk*</label>
            <select name="produk_id" required class="app-input">
                <option value="">-- Pilih Produk --</option>
                @foreach ($produks as $produk)
                    <option value="{{ $produk->id }}" @selected(old('produk_id') == $produk->id)>
                        {{ $produk->kode_produk }} — {{ $produk->nama_produk }} (Rp {{ number_format($produk->harga, 0, ',', '.') }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="app-btn-primary">Pesan Sekarang</button>
            <a href="{{ route('pemesanan.create') }}" class="app-btn-outline">Batal</a>
        </div>
    </form>
</div>

<div class="app-hero-band rounded-xl mt-8 px-7 py-7">
    <h2 class="text-xl font-bold mb-3">Cara Pemesanan</h2>
    <ol class="list-decimal list-inside space-y-1.5 text-blue-50 text-sm">
        <li>Isi seluruh data pada form pemesanan dengan lengkap dan benar.</li>
        <li>Pilih kode produk yang ingin dipesan.</li>
        <li>Klik tombol "Pesan sekarang".</li>
        <li>Admin akan memproses pesanan kamu setelah data diterima.</li>
        @guest
            <li>Punya akun? <a href="{{ route('customer.login') }}" class="underline font-medium">Masuk</a> dulu supaya pesananmu tercatat di Riwayat Pesanan.</li>
        @endguest
    </ol>
</div>
@endsection
