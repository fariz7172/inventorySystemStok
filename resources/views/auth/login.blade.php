<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventory Management Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        premiumBlue: '#1a73e8',
                        premiumGreen: '#1e8e3e',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
        .glass-panel { background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    
    <!-- Abstract Background Elements -->
    <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-blue-400/20 rounded-full blur-[100px] pointer-events-none"></div>
    <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-emerald-400/20 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="w-full max-w-5xl flex rounded-3xl shadow-2xl overflow-hidden glass-panel border border-white/50 relative z-10" x-data="{ role: 'admin' }">
        
        <!-- Left Side: Branding / Illustration -->
        <div class="w-1/2 bg-slate-900 p-12 text-white flex-col justify-between relative hidden lg:flex overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-premiumBlue/90 to-slate-900/90 z-10"></div>
            <!-- Decorative image -->
            <img src="https://images.unsplash.com/photo-1553413077-190dd305871c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Warehouse" class="absolute inset-0 w-full h-full object-cover mix-blend-overlay opacity-50 z-0">
            
            <div class="relative z-20">
                <div class="flex items-center gap-3 mb-16">
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-lg">
                        <svg class="w-6 h-6 text-premiumBlue" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <span class="text-2xl font-black tracking-tight text-white">Smart<span class="text-blue-300">IMS</span></span>
                </div>

                <h1 class="text-4xl font-bold leading-tight mb-4 text-white">Modernize Your<br>Inventory Workflow</h1>
                <p class="text-blue-100/80 text-sm leading-relaxed mb-8 max-w-sm">
                    A seamless, unified platform for managing multi-store operations, real-time tracking, and intelligent point-of-sale systems.
                </p>

                <!-- Feature checklist -->
                <div class="space-y-3">
                    <div class="flex items-center gap-3 text-sm text-blue-50 font-medium">
                        <div class="w-6 h-6 rounded-full bg-blue-500/30 flex items-center justify-center"><svg class="w-3.5 h-3.5 text-blue-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>
                        Real-time Data Sync
                    </div>
                    <div class="flex items-center gap-3 text-sm text-blue-50 font-medium">
                        <div class="w-6 h-6 rounded-full bg-emerald-500/30 flex items-center justify-center"><svg class="w-3.5 h-3.5 text-emerald-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>
                        Role-based Access Control
                    </div>
                    <div class="flex items-center gap-3 text-sm text-blue-50 font-medium">
                        <div class="w-6 h-6 rounded-full bg-blue-500/30 flex items-center justify-center"><svg class="w-3.5 h-3.5 text-blue-200" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg></div>
                        Thermal & Invoice Printing
                    </div>
                </div>
            </div>

            <div class="relative z-20 text-xs font-medium text-blue-200/50">
                &copy; {{ date('Y') }} IMS System. All rights reserved.
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="w-full lg:w-1/2 p-8 sm:p-12 xl:p-16 flex flex-col justify-center bg-white">
            
            <div class="lg:hidden flex items-center gap-2 mb-8">
                <div class="w-8 h-8 bg-premiumBlue rounded-lg flex items-center justify-center shadow-md">
                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <span class="text-xl font-black tracking-tight text-slate-800">Smart<span class="text-premiumBlue">IMS</span></span>
            </div>

            <h2 class="text-3xl font-black text-slate-800 tracking-tight mb-2">Welcome Back</h2>
            <p class="text-sm text-slate-500 mb-8 font-medium">Please sign in to access your workspace.</p>

            @if($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 text-red-600 text-sm font-semibold flex items-start gap-3">
                    <svg class="w-5 h-5 shrink-0 mt-0.5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="/login" class="space-y-5">
                @csrf
                
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-700 uppercase tracking-wide">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                        </div>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 font-medium focus:outline-none focus:ring-2 focus:ring-premiumBlue/20 focus:border-premiumBlue transition-all placeholder-slate-400"
                            placeholder="nama@perusahaan.com">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-700 uppercase tracking-wide">Kata Sandi</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <input type="password" name="password" required
                            class="block w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 font-medium focus:outline-none focus:ring-2 focus:ring-premiumBlue/20 focus:border-premiumBlue transition-all placeholder-slate-400"
                            placeholder="••••••••">
                    </div>
                </div>

                <div class="flex items-center justify-between mt-6 mb-8">
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <div class="relative flex items-center justify-center">
                            <input type="checkbox" name="remember" class="peer sr-only">
                            <div class="w-5 h-5 rounded border border-slate-300 bg-white peer-checked:bg-premiumBlue peer-checked:border-premiumBlue transition-all flex items-center justify-center">
                                <svg class="w-3 h-3 text-white opacity-0 peer-checked:opacity-100" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                        </div>
                        <span class="text-sm font-medium text-slate-500 group-hover:text-slate-700 transition-colors">Ingat Saya</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-4 px-6 bg-slate-900 hover:bg-slate-800 text-white rounded-xl font-bold text-sm tracking-wide shadow-lg shadow-slate-200 hover:shadow-xl transition-all active:scale-[0.98] flex items-center justify-center gap-2">
                    Masuk ke Sistem
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>
            </form>

            <!-- Quick Login Helper (Development Only) -->
            <div class="mt-10 border-t border-slate-100 pt-6">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3 text-center">Akses Cepat (Demo)</p>
                <div class="flex flex-wrap gap-2 justify-center">
                    <button onclick="document.querySelector('input[name=email]').value='admin@shop.com'; document.querySelector('input[name=password]').value='password';" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg text-xs font-semibold transition-colors">Admin</button>
                    <button onclick="document.querySelector('input[name=email]').value='gudang@shop.com'; document.querySelector('input[name=password]').value='password';" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg text-xs font-semibold transition-colors">Gudang</button>
                    <button onclick="document.querySelector('input[name=email]').value='kasir@shop.com'; document.querySelector('input[name=password]').value='password';" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg text-xs font-semibold transition-colors">Kasir</button>
                </div>
            </div>
            
        </div>
    </div>

</body>
</html>
