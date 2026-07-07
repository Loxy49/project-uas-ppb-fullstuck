<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Pemesanan Produk</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="bg-[var(--bg)] min-h-screen">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 app-navbar flex flex-col">
            <div class="px-6 py-5 text-lg brand border-b border-white/15">
                🛍️ Admin Pemesanan
            </div>
            <nav class="flex-1 px-3 py-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-link block {{ request()->routeIs('admin.dashboard') ? 'solid' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.produk.index') }}"
                   class="nav-link block {{ request()->routeIs('admin.produk.*') ? 'solid' : '' }}">
                    Data Produk
                </a>
                <a href="{{ route('admin.pemesanan.index') }}"
                   class="nav-link block {{ request()->routeIs('admin.pemesanan.*') ? 'solid' : '' }}">
                    Daftar Pesanan
                </a>
            </nav>
            <form method="POST" action="{{ route('admin.logout') }}" class="p-3 border-t border-white/15">
                @csrf
                <button class="nav-link block w-full text-left text-red-100">
                    Logout
                </button>
            </form>
        </aside>

        <!-- Main content -->
        <main class="flex-1 p-8">
            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-50 border border-green-200 text-green-800 px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <h1 class="text-2xl font-bold text-slate-800 mb-6">@yield('title', 'Dashboard')</h1>

            @yield('content')
        </main>
    </div>
</body>
</html>
