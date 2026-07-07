<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Pemesanan Produk</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="auth-wrapper">
        <div class="app-card p-8 w-full max-w-sm">
            <div class="auth-icon-circle mb-4">
                <span class="text-3xl">🛡️</span>
            </div>
            <h1 class="text-xl font-bold text-center mb-1">Login Admin</h1>
            <p class="text-slate-500 text-sm text-center mb-6">Sistem Informasi Pemesanan Produk</p>

            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login') }}" class="space-y-4">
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

            <a href="{{ route('pemesanan.create') }}" class="block text-center text-sm text-slate-400 mt-6 hover:underline">
                &larr; Kembali ke halaman pemesanan
            </a>
        </div>
    </div>
</body>
</html>
