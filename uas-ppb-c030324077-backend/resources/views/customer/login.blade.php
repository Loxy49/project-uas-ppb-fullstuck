@extends('layouts.public')

@section('title', 'Masuk Akun')

@section('content')
<div class="auth-wrapper">
    <div class="app-card p-8 w-full max-w-sm">
        <div class="auth-icon-circle mb-4">
            <span class="text-3xl">👤</span>
        </div>
        <h1 class="text-xl font-bold text-center mb-1">Masuk Akun</h1>
        <p class="text-slate-500 text-sm text-center mb-6">Masuk untuk melihat riwayat pesananmu.</p>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('customer.login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="app-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="app-input">
            </div>
            <div>
                <label class="app-label">Password</label>
                <input type="password" name="password" required class="app-input">
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember">
                Ingat saya
            </label>
            <button type="submit" class="app-btn-primary w-full">Masuk</button>
        </form>

        <p class="text-center text-sm text-slate-500 mt-6">
            Belum punya akun? <a href="{{ route('customer.register') }}" class="text-blue-700 font-medium hover:underline">Daftar di sini</a>
        </p>
        <a href="{{ route('pemesanan.create') }}" class="block text-center text-sm text-slate-400 mt-3 hover:underline">
            &larr; Kembali ke halaman pemesanan
        </a>
    </div>
</div>
@endsection
