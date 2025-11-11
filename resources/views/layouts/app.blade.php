<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Aplikasi Kasir</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-primary text-white shadow-lg">
            <div class="p-6 border-b border-gray-700">
                <h1 class="text-2xl font-bold">Kasir</h1>
                <p class="text-sm text-gray-300">{{ auth()->user()->role === 'admin' ? 'Administrator' : 'Kasir' }}</p>
            </div>

            <nav class="mt-6">
                <a href="{{ route('dashboard') }}" class="block px-6 py-3 hover:bg-gray-700 {{ request()->routeIs('dashboard') ? 'bg-gray-700' : '' }}">
                    Dashboard
                </a>

                <!-- Admin Only -->
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('products.index') }}" class="block px-6 py-3 hover:bg-gray-700 {{ request()->routeIs('products.*') ? 'bg-gray-700' : '' }}">
                        Data Barang
                    </a>
                    <a href="{{ route('discount-tiers.index') }}" class="block px-6 py-3 hover:bg-gray-700 {{ request()->routeIs('discount-tiers.*') ? 'bg-gray-700' : '' }}">
                        Tier Diskon
                    </a>
                @endif

                <!-- Both Roles -->
                <a href="{{ route('members.index') }}" class="block px-6 py-3 hover:bg-gray-700 {{ request()->routeIs('members.*') ? 'bg-gray-700' : '' }}">
                    Member
                </a>
                <a href="{{ route('transactions.index') }}" class="block px-6 py-3 hover:bg-gray-700 {{ request()->routeIs('transactions.*') ? 'bg-gray-700' : '' }}">
                    Transaksi
                </a>

                <!-- Reports -->
                <div class="px-6 py-3 text-sm text-gray-300 font-semibold mt-4">Laporan</div>
                <a href="{{ route('reports.stock') }}" class="block px-6 py-3 hover:bg-gray-700 {{ request()->routeIs('reports.stock') ? 'bg-gray-700' : '' }}">
                    Laporan Stok
                </a>
                <a href="{{ route('reports.transactions') }}" class="block px-6 py-3 hover:bg-gray-700 {{ request()->routeIs('reports.transactions') ? 'bg-gray-700' : '' }}">
                    Laporan Transaksi
                </a>
                <a href="{{ route('reports.members') }}" class="block px-6 py-3 hover:bg-gray-700 {{ request()->routeIs('reports.members') ? 'bg-gray-700' : '' }}">
                    Laporan Member
                </a>
            </nav>

            <!-- Logout -->
            <div class="absolute bottom-0 w-64 border-t border-gray-700">
                <form action="{{ route('logout') }}" method="POST" class="p-6">
                    @csrf
                    <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-auto">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm border-b border-border">
                <div class="flex justify-between items-center px-8 py-4">
                    <h2 class="text-xl font-semibold text-primary">@yield('header')</h2>
                    <div class="flex items-center gap-4">
                        <span class="text-sm text-secondary">{{ auth()->user()->name }}</span>
                        <div class="w-10 h-10 bg-primary text-white rounded-full flex items-center justify-center font-bold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="p-8">
                @if($errors->any())
                    <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700">
                        <strong>Error:</strong>
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>