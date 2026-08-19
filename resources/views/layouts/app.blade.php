<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'StockPro POS') }}</title>
    <!-- Tailwind CSS (CDN for quick preview) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        softGreen: '#e6f4ea',
                        softBlue: '#e8f0fe',
                        premiumBlue: '#1a73e8',
                        premiumGreen: '#1e8e3e'
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-white h-screen overflow-hidden text-slate-800 antialiased flex w-full font-sans" x-data="{ sidebarOpen: false }">

    <!-- Mobile sidebar backdrop -->
    <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-20 bg-slate-900/40 backdrop-blur-sm lg:hidden" @click="sidebarOpen = false"></div>

    <!-- Sidebar (30% Green Gradient influence) -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-30 w-72 transition-transform duration-300 lg:translate-x-0 lg:static lg:inset-0 bg-gradient-to-b from-emerald-50/80 to-white border-r border-emerald-100 flex flex-col shadow-sm">
        <div class="flex items-center h-20 px-8 border-b border-emerald-100/50 shrink-0">
            <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center mr-3 shadow-md shadow-emerald-200">
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </div>
            <h1 class="text-xl font-bold tracking-tight text-slate-800">StockPro</h1>
        </div>
        
        <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
            <p class="px-4 text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Laporan & Analisis</p>
            <div class="space-y-1">
                <a href="{{ route('sales.index') }}" class="sidebar-item {{ request()->routeIs('sales.index') ? 'active group relative' : 'group relative hover:bg-slate-50' }} flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all">
                    <div class="{{ request()->routeIs('sales.index') ? 'text-white bg-premiumBlue' : 'text-slate-400 bg-slate-100 group-hover:bg-blue-50 group-hover:text-premiumBlue' }} w-8 h-8 rounded-lg flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <span class="{{ request()->routeIs('sales.index') ? 'font-bold text-premiumBlue' : 'font-semibold text-slate-600 group-hover:text-slate-800' }}">Penjualan (Kasir)</span>
                </a>
                <a href="#" class="sidebar-item flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all group relative hover:bg-slate-50">
                    <div class="text-slate-400 bg-slate-100 group-hover:bg-blue-50 group-hover:text-premiumBlue w-8 h-8 rounded-lg flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
                    </div>
                    <span class="font-semibold text-slate-600 group-hover:text-slate-800">Laporan Stok</span>
                </a>
            </div>

            <div class="px-4 pb-2 text-xs font-semibold text-emerald-600/70 uppercase tracking-wider mt-6">Menu Utama</div>
            
            <a href="{{ url('/') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all rounded-xl {{ request()->is('/') ? 'bg-white text-premiumBlue shadow-sm shadow-blue-100 border border-blue-50' : 'text-slate-600 hover:bg-emerald-100/50 hover:text-emerald-700' }}">
                <svg class="w-5 h-5 {{ !request()->is('/') ? 'opacity-70' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard Gudang
            </a>
            
            <div class="px-4 pt-4 pb-2 text-xs font-semibold text-emerald-600/70 uppercase tracking-wider">Master Data</div>
            
            <a href="{{ route('categories.index') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all rounded-xl {{ request()->routeIs('categories.*') ? 'bg-white text-premiumBlue shadow-sm shadow-blue-100 border border-blue-50' : 'text-slate-600 hover:bg-emerald-100/50 hover:text-emerald-700' }}">
                <svg class="w-5 h-5 {{ !request()->routeIs('categories.*') ? 'opacity-70' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                Kategori Produk
            </a>
            
            <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all rounded-xl {{ request()->routeIs('products.*') ? 'bg-white text-premiumBlue shadow-sm shadow-blue-100 border border-blue-50' : 'text-slate-600 hover:bg-emerald-100/50 hover:text-emerald-700' }}">
                <svg class="w-5 h-5 {{ !request()->routeIs('products.*') ? 'opacity-70' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                Daftar Produk
            </a>
            
            <a href="{{ route('stores.index') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all rounded-xl {{ request()->routeIs('stores.*') ? 'bg-white text-premiumBlue shadow-sm shadow-blue-100 border border-blue-50' : 'text-slate-600 hover:bg-emerald-100/50 hover:text-emerald-700' }}">
                <svg class="w-5 h-5 {{ !request()->routeIs('stores.*') ? 'opacity-70' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                Daftar Outlet
            </a>
            
            <div class="px-4 pt-4 pb-2 text-xs font-semibold text-emerald-600/70 uppercase tracking-wider">Inventori Gudang</div>

            <a href="{{ route('inbound.index') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all rounded-xl {{ request()->routeIs('inbound.*') ? 'bg-white text-premiumBlue shadow-sm shadow-blue-100 border border-blue-50' : 'text-slate-600 hover:bg-emerald-100/50 hover:text-emerald-700' }}">
                <svg class="w-5 h-5 {{ !request()->routeIs('inbound.*') ? 'opacity-70' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                Barang Masuk (Inbound)
            </a>

            <a href="{{ route('transfer.index') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all rounded-xl {{ request()->routeIs('transfer.*') ? 'bg-white text-premiumBlue shadow-sm shadow-blue-100 border border-blue-50' : 'text-slate-600 hover:bg-emerald-100/50 hover:text-emerald-700' }}">
                <svg class="w-5 h-5 {{ !request()->routeIs('transfer.*') ? 'opacity-70' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                Transfer ke Cabang
            </a>
        </nav>
        
        <div class="p-5 mt-auto">
            <div class="bg-gradient-to-br from-emerald-100 to-teal-50 rounded-2xl p-4 border border-emerald-200/50">
                <div class="flex items-center gap-3 mb-3">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'User') }}&background=1e8e3e&color=fff" alt="Avatar" class="w-10 h-10 rounded-full border-2 border-white shadow-sm">
                    <div>
                        <p class="font-bold text-sm text-slate-800 truncate max-w-[120px]">{{ Auth::user()->name ?? 'User' }}</p>
                        <p class="text-xs text-emerald-600 font-medium uppercase">{{ Auth::user()->role->name ?? 'Guest' }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex justify-center items-center gap-2 py-2 text-xs font-semibold text-slate-600 bg-white rounded-lg hover:bg-slate-50 hover:text-red-600 transition border border-slate-200">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Keluar Sistem
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main content (60% White focus) -->
    <div class="flex-1 flex flex-col min-w-0 bg-slate-100 transition-all duration-300 h-screen overflow-hidden">
        
        <!-- Header -->
        <header class="flex items-center justify-between h-20 px-8 bg-white border-b border-slate-100 z-10 shrink-0">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = true" class="p-2 text-slate-400 rounded-lg lg:hidden hover:bg-slate-100 transition-colors">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <h1 class="text-xl font-bold text-slate-800">@yield('header_title', 'Dashboard')</h1>
            </div>
            
            <div class="flex items-center gap-4">
                <a href="{{ route('pos.index') }}" target="_blank" class="hidden sm:flex items-center gap-2 bg-premiumBlue hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-sm font-semibold transition-all shadow-sm">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    Buka Kasir (POS)
                </a>
                
                <!-- Notification Bell -->
                <button class="relative p-2 text-slate-400 hover:text-slate-600 transition-colors rounded-full hover:bg-slate-100">
                    <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white"></span>
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                </button>
            </div>
        </header>

        <!-- Main Workspace -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto p-6 lg:p-8">
            <div class="mx-auto max-w-7xl">
                @yield('content')
            </div>
        </main>
        
    </div>
</body>
</html>
