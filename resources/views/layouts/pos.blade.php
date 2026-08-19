<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Kasir - @yield('title', 'Toko')</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        premiumBlue: '#1a365d',
                        premiumGreen: '#10b981',
                        softBackground: '#f8fafc',
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'Helvetica Neue', 'Arial', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        
        /* Hide scrollbar for Chrome, Safari and Opera */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        /* Hide scrollbar for IE, Edge and Firefox */
        .no-scrollbar {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
    </style>
</head>
<body class="bg-softBackground text-slate-800 h-screen flex flex-col overflow-hidden">
    
    <!-- POS Navbar -->
    <nav class="bg-white border-b border-slate-200 shadow-sm z-20 shrink-0">
        <div class="px-6 py-3 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-emerald-500 rounded-xl flex items-center justify-center text-white shadow-md shadow-emerald-200">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-black text-slate-800 tracking-tight leading-none">Smart<span class="text-emerald-500">POS</span></h1>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-widest mt-1">Kasir Outlet</p>
                    </div>
                </div>
                
                <div class="h-8 w-px bg-slate-200 hidden sm:block"></div>
                
                <div class="hidden sm:flex items-center gap-2">
                    <a href="{{ route('pos.index') }}" class="px-4 py-2 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('pos.index') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50' }}">Kasir</a>
                    <a href="{{ route('pos.history') }}" class="px-4 py-2 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('pos.history') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50' }}">Riwayat</a>
                    <a href="{{ route('pos.receipts') }}" class="px-4 py-2 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('pos.receipts') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:bg-slate-50' }}">
                        Terima Barang
                        @php
                            // Count pending transfers broadly
                            $pending = \App\Models\InventoryMovement::where('type', 'transfer')->where('status', 'pending')->count();
                        @endphp
                        @if($pending > 0)
                        <span class="ml-1 bg-red-500 text-white text-xs px-1.5 py-0.5 rounded-full">{{ $pending }}</span>
                        @endif
                    </a>
                </div>
            </div>
            
            <div class="flex items-center gap-4">
                <form action="" method="GET" class="flex items-center" id="storeSelectorForm">
                    <select name="store_id" onchange="document.getElementById('storeSelectorForm').submit()" class="bg-slate-50 border border-slate-200 text-sm rounded-lg focus:ring-emerald-500 focus:border-emerald-500 block w-full p-2 font-medium text-slate-700 outline-none">
                        @php
                            $stores = \App\Models\Store::all();
                            $currentStoreId = request('store_id', session('current_store_id', $stores->first()->id ?? null));
                            if($currentStoreId) {
                                session(['current_store_id' => $currentStoreId]);
                            }
                        @endphp
                        @foreach($stores as $s)
                            <option value="{{ $s->id }}" {{ $currentStoreId == $s->id ? 'selected' : '' }}>Cabang: {{ $s->name }}</option>
                        @endforeach
                        @if($stores->count() == 0)
                            <option value="">Belum ada Cabang</option>
                        @endif
                    </select>
                </form>
                
                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 bg-emerald-50/50 rounded-lg border border-emerald-100">
                    <div class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold text-xs uppercase">
                        {{ substr(Auth::user()->name ?? 'K', 0, 1) }}
                    </div>
                    <div>
                        <p class="text-xs font-bold text-emerald-800 leading-tight">{{ Auth::user()->name ?? 'Kasir' }}</p>
                        <p class="text-[10px] text-emerald-600 font-semibold uppercase">{{ Auth::user()->role->name ?? 'Role' }}</p>
                    </div>
                </div>

                <a href="{{ url('/') }}" class="flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-slate-800 transition-colors bg-white border border-slate-200 px-3 py-2 rounded-lg">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    <span class="hidden sm:inline">Back Office</span>
                </a>

                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="flex items-center justify-center p-2 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors border border-transparent hover:border-red-100" title="Keluar">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </button>
                </form>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main class="flex-1 flex overflow-hidden">
        @yield('content')
    </main>

</body>
</html>
