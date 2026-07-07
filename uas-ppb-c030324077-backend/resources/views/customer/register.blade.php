@extends('layouts.public')

@section('title', 'Daftar Akun')

@section('content')
<div class="auth-wrapper">
    <div class="app-card p-8 w-full max-w-sm">
        <div class="auth-icon-circle mb-4">
            <span class="text-3xl">📝</span>
        </div>
        <h1 class="text-xl font-bold text-center mb-1">Daftar Akun Baru</h1>
        <p class="text-slate-500 text-sm text-center mb-6">Supaya pesananmu tercatat & mudah dipantau.</p>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('customer.register') }}" class="space-y-4">
            @csrf
            <div>
                <label class="app-label">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus class="app-input">
            </div>
            <div>
                <label class="app-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="app-input">
            </div>
            <div>
                <label class="app-label">Password</label>
                <input type="password" name="password" required class="app-input">
            </div>
            <div>
                <label class="app-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required class="app-input">
            </div>
            <button type="submit" class="app-btn-primary w-full">Daftar</button>
        </form>

        <p class="text-center text-sm text-slate-500 mt-6">
            Sudah punya akun? <a href="{{ route('customer.login') }}" class="text-blue-700 font-medium hover:underline">Masuk di sini</a>
        </p>
        <a href="{{ route('pemesanan.create') }}" class="block text-center text-sm text-slate-400 mt-3 hover:underline">
            &larr; Kembali ke halaman pemesanan
        </a>
    </div>
</div>
@endsection
