<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pemesanan Produk')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <nav class="app-navbar">
        <div class="max-w-4xl mx-auto px-6 py-3 flex items-center justify-between">
            <a href="{{ route('pemesanan.create') }}" class="brand flex items-center gap-2">
                <span>🛍️</span> SI Pemesanan Produk
            </a>
            <div class="flex items-center gap-1">
                @auth
                    <a href="{{ route('customer.riwayat') }}" class="nav-link">Riwayat Pesanan</a>
                    <span class="nav-link solid">Halo, {{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('customer.logout') }}" class="inline">
                        @csrf
                        <button class="nav-link">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('customer.login') }}" class="nav-link">Masuk</a>
                    <a href="{{ route('customer.register') }}" class="nav-link solid">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-6 py-8">
        @if (session('success'))
            <div class="mb-5 rounded-lg bg-green-50 border border-green-200 text-green-800 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center text-xs text-slate-400 py-8">
        &copy; {{ date('Y') }} Sistem Informasi Pemesanan Produk — Poliban ·
        <a href="{{ route('admin.login') }}" class="hover:underline">Login Admin</a>
    </footer>
</body>
</html>
