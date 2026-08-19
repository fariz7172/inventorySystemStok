<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMS Audio - Professional Sound Systems</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Outfit', 'sans-serif'] },
                    colors: {
                        audioDark: '#0A0A0A',
                        audioGray: '#1A1A1A',
                        audioLight: '#2A2A2A',
                        neonGold: '#D4AF37',
                        neonBlue: '#00F0FF',
                    },
                    animation: {
                        'blob': 'blob 7s infinite',
                    },
                    keyframes: {
                        blob: {
                            '0%': { transform: 'translate(0px, 0px) scale(1)' },
                            '33%': { transform: 'translate(30px, -50px) scale(1.1)' },
                            '66%': { transform: 'translate(-20px, 20px) scale(0.9)' },
                            '100%': { transform: 'translate(0px, 0px) scale(1)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { background-color: #0A0A0A; color: #ffffff; }
        .glass-nav { background: rgba(10, 10, 10, 0.8); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(255, 255, 255, 0.05); }
        .product-card { background: linear-gradient(145deg, #1A1A1A 0%, #0f0f0f 100%); border: 1px solid rgba(255, 255, 255, 0.03); }
        .product-card:hover { border-color: rgba(212, 175, 55, 0.3); box-shadow: 0 10px 30px -10px rgba(212, 175, 55, 0.15); transform: translateY(-4px); }
        
        /* Hide scrollbar for carousel but allow scrolling */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        [x-cloak] { display: none !important; }
    </style>
</head>
<body x-data="store()" x-init="initStore()" class="font-sans antialiased overflow-x-hidden selection:bg-neonGold selection:text-black relative">

    <!-- Ambient Background Blobs -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
        <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-neonBlue/10 rounded-full blur-[120px] mix-blend-screen animate-blob"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[500px] h-[500px] bg-neonGold/10 rounded-full blur-[120px] mix-blend-screen animate-blob" style="animation-delay: 2s;"></div>
    </div>

    <!-- Navigation -->
    <nav class="fixed w-full z-50 glass-nav transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                
                <!-- Logo -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-neonGold to-amber-700 rounded-xl flex items-center justify-center shadow-lg shadow-neonGold/20">
                        <svg class="w-6 h-6 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15.536 8.464a5 5 0 010 7.072M18.364 5.636a9 9 0 010 12.728M5 12h4m-4 0a4 4 0 118 0m-4 0v4m0-4V8"></path></svg>
                    </div>
                    <span class="text-2xl font-black tracking-tight text-white">IMS<span class="text-neonGold">Audio</span></span>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#" class="text-sm font-semibold text-gray-300 hover:text-white transition-colors">Home</a>
                    <a href="#products" class="text-sm font-semibold text-gray-300 hover:text-white transition-colors">Katalog Produk</a>
                    
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-white/5 hover:bg-white/10 text-white rounded-lg text-sm font-semibold transition-colors border border-white/10">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 bg-white/5 hover:bg-white/10 text-white rounded-lg text-sm font-semibold transition-colors border border-white/10">Staff Login</a>
                    @endauth
                </div>

                <!-- Cart & Wishlist Icons -->
                <div class="flex items-center gap-4">
                    <button @click="isWishlistOpen = true" class="relative p-2 text-gray-400 hover:text-neonGold transition-colors group">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        <span x-show="wishlist.length > 0" x-text="wishlist.length" class="absolute top-0 right-0 w-4 h-4 bg-neonGold text-black text-[10px] font-bold flex items-center justify-center rounded-full border-2 border-audioDark"></span>
                    </button>
                    <button @click="isCartOpen = true" class="relative p-2 text-gray-400 hover:text-neonBlue transition-colors group">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span x-show="cart.length > 0" x-text="cartTotalItems" class="absolute top-0 right-0 w-4 h-4 bg-neonBlue text-black text-[10px] font-bold flex items-center justify-center rounded-full border-2 border-audioDark"></span>
                    </button>
                </div>

            </div>
        </div>
    </nav>

    <!-- Hero Carousel -->
    <div class="relative pt-20 pb-10 lg:pt-32 lg:pb-20 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-audioGray rounded-[2rem] overflow-hidden border border-white/5 shadow-2xl relative h-[400px] lg:h-[500px]" x-data="carousel()">
                
                <!-- Slides -->
                <div class="relative w-full h-full">
                    <!-- Slide 1 -->
                    <div x-show="activeSlide === 1" x-transition.opacity.duration.500ms class="absolute inset-0 w-full h-full flex items-center">
                        <img src="https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80" alt="Mixer" class="absolute inset-0 w-full h-full object-cover opacity-40 mix-blend-luminosity">
                        <div class="absolute inset-0 bg-gradient-to-r from-audioDark via-audioDark/80 to-transparent"></div>
                        <div class="relative z-10 px-8 lg:px-16 w-full max-w-3xl">
                            <span class="px-3 py-1 bg-neonGold/10 text-neonGold border border-neonGold/20 rounded-full text-xs font-bold uppercase tracking-wider mb-4 inline-block">New Arrival</span>
                            <h2 class="text-4xl lg:text-6xl font-black leading-tight mb-4 text-white">Pro Audio <br><span class="text-neonGold">Mixing Consoles</span></h2>
                            <p class="text-gray-400 text-lg mb-8 max-w-xl">Tingkatkan kualitas produksi audio Anda dengan mixer analog dan digital kelas dunia.</p>
                            <a href="#products" class="px-8 py-3.5 bg-neonGold hover:bg-amber-400 text-black rounded-xl font-bold transition-all shadow-lg shadow-neonGold/20 inline-flex items-center gap-2">
                                Belanja Sekarang
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Slide 2 -->
                    <div x-show="activeSlide === 2" x-transition.opacity.duration.500ms class="absolute inset-0 w-full h-full flex items-center" style="display: none;">
                        <img src="https://images.unsplash.com/photo-1545127398-14699f92334b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80" alt="Speakers" class="absolute inset-0 w-full h-full object-cover opacity-40 mix-blend-luminosity">
                        <div class="absolute inset-0 bg-gradient-to-r from-audioDark via-audioDark/80 to-transparent"></div>
                        <div class="relative z-10 px-8 lg:px-16 w-full max-w-3xl">
                            <span class="px-3 py-1 bg-neonBlue/10 text-neonBlue border border-neonBlue/20 rounded-full text-xs font-bold uppercase tracking-wider mb-4 inline-block">Best Seller</span>
                            <h2 class="text-4xl lg:text-6xl font-black leading-tight mb-4 text-white">High Fidelity <br><span class="text-neonBlue">Loudspeakers</span></h2>
                            <p class="text-gray-400 text-lg mb-8 max-w-xl">Suara jernih dan dentuman bass yang menggelegar untuk panggung maupun studio Anda.</p>
                            <a href="#products" class="px-8 py-3.5 bg-neonBlue hover:bg-cyan-400 text-black rounded-xl font-bold transition-all shadow-lg shadow-neonBlue/20 inline-flex items-center gap-2">
                                Lihat Koleksi
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Carousel Controls -->
                <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex items-center gap-3 z-20">
                    <button @click="activeSlide = 1" :class="activeSlide === 1 ? 'w-8 bg-neonGold' : 'w-2 bg-white/30'" class="h-2 rounded-full transition-all duration-300"></button>
                    <button @click="activeSlide = 2" :class="activeSlide === 2 ? 'w-8 bg-neonBlue' : 'w-2 bg-white/30'" class="h-2 rounded-full transition-all duration-300"></button>
                </div>
                
                <button @click="prev()" class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-black/50 hover:bg-black text-white rounded-full flex items-center justify-center backdrop-blur transition-all border border-white/10 z-20">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <button @click="next()" class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-black/50 hover:bg-black text-white rounded-full flex items-center justify-center backdrop-blur transition-all border border-white/10 z-20">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Product Catalog Section -->
    <div id="products" class="relative z-10 py-10 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
                <div>
                    <h3 class="text-3xl font-black text-white mb-2">Premium Equipment</h3>
                    <p class="text-gray-400 font-medium">Jelajahi koleksi sound system terbaik kami.</p>
                </div>

                <!-- Filters & Search -->
                <div class="flex items-center gap-3">
                    <form action="#products" method="GET" class="flex items-center gap-3 w-full md:w-auto">
                        <select name="category" onchange="this.form.submit()" class="bg-audioLight border border-white/10 text-white text-sm rounded-xl focus:ring-neonGold focus:border-neonGold p-3 outline-none cursor-pointer">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <div class="relative group w-full md:w-64">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari alat..." class="w-full pl-10 pr-4 py-3 bg-audioLight border border-white/10 rounded-xl text-sm focus:outline-none focus:border-neonGold focus:ring-1 focus:ring-neonGold text-white placeholder-gray-500 transition-all">
                            <svg class="w-4 h-4 text-gray-500 absolute left-3.5 top-3.5 group-focus-within:text-neonGold transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse($products as $product)
                <div x-data='{ activeImage: 0, images: @json($product->photos ?? []) }' class="product-card rounded-2xl overflow-hidden flex flex-col group transition-all duration-300">
                    @if($product->photos && count($product->photos) > 1)
                    <div @click='openProductModal({{ json_encode([ "id" => $product->id, "name" => $product->name, "price" => $product->price, "original_price" => $product->original_price, "photo" => $product->photo ? (Str::startsWith($product->photo, "http") ? $product->photo : asset("storage/" . $product->photo)) : "", "photos" => $product->photos ? array_map(function($p){return Str::startsWith($p, "http") ? $p : asset("storage/".$p);}, (array)$product->photos) : [], "description" => (string)$product->description, "category" => $product->category->name ?? "Uncategorized", "sku" => $product->sku, "shopee_url" => $product->shopee_url, "tokopedia_url" => $product->tokopedia_url ]) }})' class="relative h-56 bg-audioLight/50 flex items-center justify-center overflow-hidden group/slider cursor-pointer">
                        <template x-for="(img, index) in images" :key="index">
                            <img :src="img.startsWith('http') ? img : '{{ asset('storage') }}/' + img" alt="{{ $product->name }}" class="w-full h-full object-cover absolute inset-0 transition-opacity duration-500" :class="activeImage === index ? 'opacity-100 z-0 group-hover:scale-110' : 'opacity-0 -z-10'">
                        </template>
                        
                        <!-- Controls -->
                        <button @click.stop.prevent="activeImage = activeImage === 0 ? images.length - 1 : activeImage - 1" class="absolute left-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/50 text-white flex items-center justify-center opacity-0 group-hover/slider:opacity-100 transition-opacity hover:bg-neonGold z-10">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <button @click.stop.prevent="activeImage = activeImage === images.length - 1 ? 0 : activeImage + 1" class="absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/50 text-white flex items-center justify-center opacity-0 group-hover/slider:opacity-100 transition-opacity hover:bg-neonGold z-10">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                        
                        <!-- Dots -->
                        <div class="absolute bottom-2 left-1/2 -translate-x-1/2 flex gap-1 z-10" @click.stop>
                            <template x-for="(img, index) in images" :key="index">
                                <button @click.stop="activeImage = index" class="w-1.5 h-1.5 rounded-full transition-colors" :class="activeImage === index ? 'bg-neonGold' : 'bg-white/50'"></button>
                            </template>
                        </div>
                    @else
                    <div @click='openProductModal({{ json_encode([ "id" => $product->id, "name" => $product->name, "price" => $product->price, "original_price" => $product->original_price, "photo" => $product->photo ? (Str::startsWith($product->photo, "http") ? $product->photo : asset("storage/" . $product->photo)) : "", "photos" => $product->photos ? array_map(function($p){return Str::startsWith($p, "http") ? $p : asset("storage/".$p);}, (array)$product->photos) : [], "description" => (string)$product->description, "category" => $product->category->name ?? "Uncategorized", "sku" => $product->sku, "shopee_url" => $product->shopee_url, "tokopedia_url" => $product->tokopedia_url ]) }})' class="relative h-56 bg-audioLight/50 flex items-center justify-center overflow-hidden cursor-pointer">
                        @if($product->photo)
                            <img src="{{ Str::startsWith($product->photo, 'http') ? $product->photo : asset('storage/' . $product->photo) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                            <div class="text-gray-600">
                                <svg class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                    @endif
                        
                        <!-- Actions Overlay -->
                        <div class="absolute top-3 right-3 flex flex-col gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300 translate-x-4 group-hover:translate-x-0 z-20">
                            <button @click.stop="toggleWishlist({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, '{{ $product->photo ? (Str::startsWith($product->photo, 'http') ? $product->photo : asset('storage/' . $product->photo)) : '' }}')" 
                                    class="w-10 h-10 rounded-full bg-white/10 hover:bg-neonGold backdrop-blur-md flex items-center justify-center text-white transition-all shadow-lg">
                                <svg class="w-5 h-5" :class="isInWishlist({{ $product->id }}) ? 'fill-current text-white' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            </button>
                        </div>
                    </div>
                    
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="text-xs font-bold text-neonGold uppercase tracking-wider mb-2">{{ $product->category->name ?? 'Uncategorized' }}</div>
                        <h4 @click='openProductModal({{ json_encode([ "id" => $product->id, "name" => $product->name, "price" => $product->price, "original_price" => $product->original_price, "photo" => $product->photo ? (Str::startsWith($product->photo, "http") ? $product->photo : asset("storage/" . $product->photo)) : "", "photos" => $product->photos ? array_map(function($p){return Str::startsWith($p, "http") ? $p : asset("storage/".$p);}, (array)$product->photos) : [], "description" => (string)$product->description, "category" => $product->category->name ?? "Uncategorized", "sku" => $product->sku, "shopee_url" => $product->shopee_url, "tokopedia_url" => $product->tokopedia_url ]) }})' class="text-lg font-bold text-white mb-1 line-clamp-2 cursor-pointer hover:text-neonGold transition-colors">{{ $product->name }}</h4>
                        <div class="text-sm font-semibold text-gray-500 mb-3">SKU: {{ $product->sku ?? '-' }}</div>
                        
                        @if($product->description)
                            <p class="text-sm text-gray-400 mb-4 line-clamp-2 leading-relaxed">{{ $product->description }}</p>
                        @endif

                        <div class="mt-auto pt-4 flex items-end justify-between border-t border-white/5">
                            <div>
                                <span class="text-[10px] text-gray-500 uppercase tracking-widest block mb-0.5">Harga</span>
                                <div class="flex items-center gap-2">
                                    <span class="text-lg font-black text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                    @if($product->original_price && $product->original_price > $product->price)
                                        <span class="text-xs text-gray-500 line-through">Rp {{ number_format($product->original_price, 0, ',', '.') }}</span>
                                        @php
                                            $discount = round((($product->original_price - $product->price) / $product->original_price) * 100);
                                        @endphp
                                        <span class="text-[10px] bg-red-500/20 text-red-500 px-1.5 py-0.5 rounded font-bold">-{{ $discount }}%</span>
                                    @endif
                                </div>
                            </div>
                            <button @click="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, '{{ $product->photo ? (Str::startsWith($product->photo, 'http') ? $product->photo : asset('storage/' . $product->photo)) : '' }}')" 
                                    class="w-10 h-10 rounded-xl bg-white/5 hover:bg-neonBlue flex items-center justify-center text-white hover:text-black transition-all">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </button>
                        </div>

                        <!-- Links & Buttons -->
                        <div class="mt-4 flex flex-col gap-2">
                            <button @click="buyViaWhatsApp('{{ addslashes($product->name) }}', {{ $product->price }})" class="w-full flex items-center justify-center gap-2 py-2.5 bg-green-500/10 hover:bg-green-500 text-green-500 hover:text-black border border-green-500/20 rounded-lg text-xs font-bold uppercase tracking-wider transition-all">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                Tanya Kami
                            </button>
                            
                            @if($product->shopee_url || $product->tokopedia_url)
                            <div class="flex items-center gap-2">
                                @if($product->shopee_url)
                                    <a href="{{ $product->shopee_url }}" target="_blank" class="flex-1 text-center py-2 bg-[#EE4D2D]/10 hover:bg-[#EE4D2D] text-[#EE4D2D] hover:text-white border border-[#EE4D2D]/20 rounded-lg text-[10px] font-bold uppercase tracking-wider transition-colors">Shopee</a>
                                @endif
                                @if($product->tokopedia_url)
                                    <a href="{{ $product->tokopedia_url }}" target="_blank" class="flex-1 text-center py-2 bg-[#00AA5B]/10 hover:bg-[#00AA5B] text-[#00AA5B] hover:text-white border border-[#00AA5B]/20 rounded-lg text-[10px] font-bold uppercase tracking-wider transition-colors">Tokopedia</a>
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full py-20 text-center">
                    <div class="w-20 h-20 bg-audioLight rounded-full flex items-center justify-center mx-auto mb-4 border border-white/5">
                        <svg class="w-10 h-10 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Produk Tidak Ditemukan</h3>
                    <p class="text-gray-400">Silakan coba kata kunci pencarian atau kategori lain.</p>
                </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $products->links('pagination::tailwind') }}
            </div>
        </div>
    </div>

    <!-- Store Location & Info Section -->
    <div class="relative z-10 py-16 bg-audioDark border-t border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div>
                    <h3 class="text-3xl font-black text-white mb-6">Kunjungi <span class="text-neonGold">Toko Kami</span></h3>
                    <p class="text-gray-400 mb-8 leading-relaxed">Coba langsung kualitas suara dari berbagai perangkat premium yang kami sediakan. Tim ahli kami siap membantu Anda memilih alat yang paling tepat untuk kebutuhan Anda.</p>
                    
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-white/5 flex items-center justify-center text-neonGold shrink-0 border border-white/10">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-white mb-1">Alamat Toko</h4>
                                <p class="text-gray-400">Jl. Jendral Sudirman No. 123,<br>Kawasan Pusat Bisnis,<br>Jakarta 12345</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-white/5 flex items-center justify-center text-neonBlue shrink-0 border border-white/10">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-white mb-1">Jam Operasional</h4>
                                <ul class="text-gray-400 space-y-1">
                                    <li class="flex justify-between w-48"><span>Senin - Jumat:</span> <span>09:00 - 18:00</span></li>
                                    <li class="flex justify-between w-48"><span>Sabtu:</span> <span>09:00 - 15:00</span></li>
                                    <li class="flex justify-between w-48 text-red-400"><span>Minggu:</span> <span>Tutup</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="h-[400px] rounded-2xl overflow-hidden border border-white/10 shadow-2xl relative bg-audioLight flex items-center justify-center">
                    <!-- Google Maps placeholder image -->
                    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1524661135-423995f22d0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80')] bg-cover bg-center opacity-40"></div>
                    <div class="absolute inset-0 bg-audioDark/50 mix-blend-multiply"></div>
                    
                    <a href="#" class="relative z-10 px-6 py-3 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-xl text-white font-bold transition-colors border border-white/20 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                        Buka di Google Maps
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="border-t border-white/5 bg-audioDark py-12 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                
                <div class="flex flex-col items-center md:items-start gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-gradient-to-br from-gray-700 to-gray-900 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15.536 8.464a5 5 0 010 7.072M18.364 5.636a9 9 0 010 12.728M5 12h4m-4 0a4 4 0 118 0m-4 0v4m0-4V8"></path></svg>
                        </div>
                        <span class="text-xl font-black tracking-tight text-white">IMS<span class="text-gray-500">Audio</span></span>
                    </div>
                    <p class="text-sm text-gray-500 text-center md:text-left max-w-xs">Penyedia peralatan sound system dan audio profesional terpercaya.</p>
                </div>
                
                <!-- Marketplaces & Social -->
                <div class="flex flex-col items-center md:items-end gap-4">
                    <div class="flex items-center gap-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-[#EE4D2D]/20 hover:text-[#EE4D2D] text-gray-400 transition-colors border border-white/10" title="Shopee">
                            <span class="font-black text-xs">SHP</span>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-[#00AA5B]/20 hover:text-[#00AA5B] text-gray-400 transition-colors border border-white/10" title="Tokopedia">
                            <span class="font-black text-xs">TOK</span>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center hover:bg-pink-500/20 hover:text-pink-500 text-gray-400 transition-colors border border-white/10" title="Instagram">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-xs text-gray-600">&copy; {{ date('Y') }} IMS Audio System. All rights reserved.</p>
                <div class="flex gap-4 text-xs text-gray-600">
                    <a href="#" class="hover:text-gray-400">Syarat & Ketentuan</a>
                    <a href="#" class="hover:text-gray-400">Kebijakan Privasi</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Cart Offcanvas -->
    <div x-show="isCartOpen" class="fixed inset-0 z-[60] overflow-hidden" style="display: none;">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity" @click="isCartOpen = false" x-show="isCartOpen" x-transition.opacity></div>
        <div class="fixed inset-y-0 right-0 w-full max-w-md bg-audioGray border-l border-white/10 shadow-2xl transform transition-transform" x-show="isCartOpen" x-transition:enter="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="translate-x-0" x-transition:leave-end="translate-x-full">
            <div class="h-full flex flex-col">
                <div class="px-6 py-5 border-b border-white/10 flex items-center justify-between bg-audioDark">
                    <h2 class="text-xl font-black text-white flex items-center gap-3">
                        <svg class="w-6 h-6 text-neonBlue" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        Keranjang Belanja
                    </h2>
                    <button @click="isCartOpen = false" class="text-gray-400 hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <div class="flex-1 overflow-y-auto p-6 space-y-4 no-scrollbar">
                    <template x-if="cart.length === 0">
                        <div class="text-center py-20">
                            <svg class="w-16 h-16 text-gray-600 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            <p class="text-gray-400 font-medium">Keranjang Anda masih kosong</p>
                        </div>
                    </template>
                    
                    <template x-for="item in cart" :key="item.id">
                        <div class="flex gap-4 p-4 rounded-xl bg-audioLight border border-white/5">
                            <div class="w-20 h-20 bg-audioDark rounded-lg flex items-center justify-center p-2 shrink-0">
                                <template x-if="item.photo">
                                    <img :src="item.photo" class="max-w-full max-h-full object-contain">
                                </template>
                                <template x-if="!item.photo">
                                    <svg class="w-8 h-8 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </template>
                            </div>
                            <div class="flex-1 flex flex-col justify-between">
                                <div>
                                    <h4 class="text-sm font-bold text-white leading-tight mb-1" x-text="item.name"></h4>
                                    <p class="text-xs font-semibold text-neonBlue" x-text="'Rp ' + item.price.toLocaleString('id-ID')"></p>
                                </div>
                                <div class="flex items-center justify-between mt-2">
                                    <div class="flex items-center gap-3 bg-audioDark rounded-lg px-2 py-1">
                                        <button @click="updateQuantity(item.id, -1)" class="text-gray-400 hover:text-white"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg></button>
                                        <span class="text-xs font-bold w-4 text-center text-white" x-text="item.quantity"></span>
                                        <button @click="updateQuantity(item.id, 1)" class="text-gray-400 hover:text-white"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg></button>
                                    </div>
                                    <button @click="removeFromCart(item.id)" class="text-xs text-red-500 hover:text-red-400 font-semibold underline">Hapus</button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="p-6 bg-audioDark border-t border-white/10" x-show="cart.length > 0">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-gray-400 font-medium text-sm">Total Belanja</span>
                        <span class="text-2xl font-black text-white" x-text="'Rp ' + cartTotalAmount.toLocaleString('id-ID')"></span>
                    </div>
                    <button @click="checkoutWhatsApp()" class="w-full py-4 bg-green-500 hover:bg-green-400 text-black rounded-xl font-black tracking-wide text-sm transition-colors flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Checkout via WhatsApp
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Wishlist Offcanvas -->
    <div x-show="isWishlistOpen" class="fixed inset-0 z-[60] overflow-hidden" style="display: none;">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity" @click="isWishlistOpen = false" x-show="isWishlistOpen" x-transition.opacity></div>
        <div class="fixed inset-y-0 right-0 w-full max-w-md bg-audioGray border-l border-white/10 shadow-2xl transform transition-transform" x-show="isWishlistOpen" x-transition:enter="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="translate-x-0" x-transition:leave-end="translate-x-full">
            <div class="h-full flex flex-col">
                <div class="px-6 py-5 border-b border-white/10 flex items-center justify-between bg-audioDark">
                    <h2 class="text-xl font-black text-white flex items-center gap-3">
                        <svg class="w-6 h-6 text-neonGold" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        Wishlist Tersimpan
                    </h2>
                    <button @click="isWishlistOpen = false" class="text-gray-400 hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <div class="flex-1 overflow-y-auto p-6 space-y-4 no-scrollbar">
                    <template x-if="wishlist.length === 0">
                        <div class="text-center py-20">
                            <svg class="w-16 h-16 text-gray-600 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                            <p class="text-gray-400 font-medium">Belum ada produk favorit.</p>
                        </div>
                    </template>
                    
                    <template x-for="item in wishlist" :key="item.id">
                        <div class="flex gap-4 p-4 rounded-xl bg-audioLight border border-white/5">
                            <div class="w-20 h-20 bg-audioDark rounded-lg flex items-center justify-center p-2 shrink-0">
                                <template x-if="item.photo">
                                    <img :src="item.photo" class="max-w-full max-h-full object-contain">
                                </template>
                                <template x-if="!item.photo">
                                    <svg class="w-8 h-8 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </template>
                            </div>
                            <div class="flex-1 flex flex-col justify-between">
                                <div>
                                    <h4 class="text-sm font-bold text-white leading-tight mb-1" x-text="item.name"></h4>
                                    <p class="text-xs font-semibold text-neonGold" x-text="'Rp ' + item.price.toLocaleString('id-ID')"></p>
                                </div>
                                <div class="flex items-center justify-between mt-2">
                                    <button @click="addToCart(item.id, item.name, item.price, item.photo); toggleWishlist(item.id, item.name, item.price, item.photo);" class="text-xs font-bold text-neonBlue hover:text-white transition-colors flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                        Pindah ke Cart
                                    </button>
                                    <button @click="toggleWishlist(item.id, item.name, item.price, item.photo)" class="text-xs text-red-500 hover:text-red-400 font-semibold underline">Hapus</button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Detail Modal -->
    <div x-show="selectedProduct" class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6" x-cloak>
        <div x-show="selectedProduct" x-transition.opacity.duration.300ms class="absolute inset-0 bg-black/80 backdrop-blur-sm" @click="closeProductModal()"></div>
        
        <div x-show="selectedProduct" x-transition.scale.duration.300ms class="relative w-full max-w-4xl max-h-[90vh] overflow-y-auto bg-[#111111] border border-white/10 rounded-3xl shadow-2xl z-10 flex flex-col md:flex-row no-scrollbar">
            
            <!-- Close Button -->
            <button @click="closeProductModal()" class="absolute top-4 right-4 z-50 w-10 h-10 bg-black/50 hover:bg-red-500 rounded-full text-white flex items-center justify-center backdrop-blur-md transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <!-- Image/Gallery Section -->
            <div class="w-full md:w-1/2 bg-[#1A1A1A] relative min-h-[300px] md:min-h-[400px] flex items-center justify-center p-6">
                <!-- If Multiple Photos -->
                <template x-if="selectedProduct && selectedProduct.photos && selectedProduct.photos.length > 1">
                    <div x-data="{ activeIndex: 0 }" class="w-full h-full relative group">
                        <template x-for="(img, idx) in selectedProduct.photos" :key="idx">
                            <img :src="img" class="absolute inset-0 w-full h-full object-contain transition-opacity duration-500" :class="activeIndex === idx ? 'opacity-100 z-10' : 'opacity-0 z-0'">
                        </template>
                        <!-- Controls -->
                        <button @click="activeIndex = activeIndex === 0 ? selectedProduct.photos.length - 1 : activeIndex - 1" class="absolute left-2 top-1/2 -translate-y-1/2 z-20 w-10 h-10 bg-black/50 hover:bg-neonGold rounded-full text-white flex items-center justify-center backdrop-blur-md transition-colors opacity-0 group-hover:opacity-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <button @click="activeIndex = activeIndex === selectedProduct.photos.length - 1 ? 0 : activeIndex + 1" class="absolute right-2 top-1/2 -translate-y-1/2 z-20 w-10 h-10 bg-black/50 hover:bg-neonGold rounded-full text-white flex items-center justify-center backdrop-blur-md transition-colors opacity-0 group-hover:opacity-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                        <!-- Thumbnails -->
                        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2 z-20">
                            <template x-for="(img, idx) in selectedProduct.photos" :key="idx">
                                <button @click="activeIndex = idx" class="w-12 h-12 rounded-lg border-2 overflow-hidden transition-colors bg-black" :class="activeIndex === idx ? 'border-neonGold' : 'border-transparent opacity-50'">
                                    <img :src="img" class="w-full h-full object-cover">
                                </button>
                            </template>
                        </div>
                    </div>
                </template>
                
                <!-- If Single Photo -->
                <template x-if="selectedProduct && (!selectedProduct.photos || selectedProduct.photos.length <= 1)">
                    <div class="w-full h-full relative">
                        <template x-if="selectedProduct.photo">
                            <img :src="selectedProduct.photo" class="w-full h-full object-contain absolute inset-0">
                        </template>
                        <template x-if="!selectedProduct.photo">
                            <div class="w-full h-full flex items-center justify-center absolute inset-0">
                                <svg class="w-24 h-24 text-white/10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        </template>
                    </div>
                </template>
            </div>

            <!-- Details Section -->
            <div class="w-full md:w-1/2 p-6 md:p-10 flex flex-col relative z-20 bg-audioDark">
                <div class="mb-4">
                    <span class="text-xs font-bold text-neonGold uppercase tracking-widest px-3 py-1 bg-neonGold/10 rounded-full" x-text="selectedProduct?.category"></span>
                    <span class="text-xs font-semibold text-gray-500 ml-2" x-text="'SKU: ' + (selectedProduct?.sku || '-')"></span>
                </div>
                
                <h2 class="text-2xl md:text-3xl font-black text-white mb-4 leading-tight" x-text="selectedProduct?.name"></h2>
                
                <div class="mb-6 pb-6 border-b border-white/10">
                    <div class="flex items-end gap-3 mb-2">
                        <span class="text-3xl font-black text-neonBlue" x-text="selectedProduct ? 'Rp ' + selectedProduct.price.toLocaleString('id-ID') : ''"></span>
                        <template x-if="selectedProduct?.original_price && selectedProduct.original_price > selectedProduct.price">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-sm text-gray-500 line-through" x-text="'Rp ' + selectedProduct.original_price.toLocaleString('id-ID')"></span>
                                <span class="text-xs font-bold text-red-500 bg-red-500/20 px-2 py-0.5 rounded" x-text="'-' + Math.round(((selectedProduct.original_price - selectedProduct.price) / selectedProduct.original_price) * 100) + '%'"></span>
                            </div>
                        </template>
                    </div>
                </div>
                
                <div class="mb-6 flex-1">
                    <h4 class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-3">Deskripsi Produk</h4>
                    <div class="text-sm text-gray-300 leading-relaxed whitespace-pre-wrap" x-text="selectedProduct?.description || 'Tidak ada deskripsi tersedia.'"></div>
                </div>

                <div class="flex flex-col gap-3 mt-auto pt-6 border-t border-white/10">
                    <button @click="addToCart(selectedProduct.id, selectedProduct.name, selectedProduct.price, selectedProduct.photo); closeProductModal();" class="w-full py-4 bg-neonBlue hover:bg-white text-black font-black uppercase tracking-wider rounded-xl transition-colors flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        Tambah ke Keranjang
                    </button>
                    
                    <button @click="buyViaWhatsApp(selectedProduct.name, selectedProduct.price)" class="w-full py-4 bg-green-500/10 hover:bg-green-500 text-green-500 hover:text-black border border-green-500/20 font-black uppercase tracking-wider rounded-xl transition-all flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Tanya Kami via WA
                    </button>
                    
                    <div class="flex items-center gap-2 mt-2" x-show="selectedProduct?.shopee_url || selectedProduct?.tokopedia_url">
                        <template x-if="selectedProduct?.shopee_url">
                            <a :href="selectedProduct.shopee_url" target="_blank" class="flex-1 py-3 bg-[#EE4D2D]/10 hover:bg-[#EE4D2D] text-[#EE4D2D] hover:text-white border border-[#EE4D2D]/20 rounded-xl font-bold uppercase tracking-wider text-center transition-colors text-xs">Shopee</a>
                        </template>
                        <template x-if="selectedProduct?.tokopedia_url">
                            <a :href="selectedProduct.tokopedia_url" target="_blank" class="flex-1 py-3 bg-green-100 hover:bg-green-500 text-green-600 hover:text-white border border-green-200 rounded-xl font-bold uppercase tracking-wider text-center transition-colors text-xs">Tokopedia</a>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- AlpineJS Logic -->
    <script>
        // AlpineJS Global Store Logic for Local Storage Carts
        document.addEventListener('alpine:init', () => {
            Alpine.data('carousel', () => ({
                activeSlide: 1,
                interval: null,
                init() {
                    this.startAutoPlay();
                },
                next() {
                    this.activeSlide = this.activeSlide === 1 ? 2 : 1;
                    this.resetAutoPlay();
                },
                prev() {
                    this.activeSlide = this.activeSlide === 1 ? 2 : 1;
                    this.resetAutoPlay();
                },
                startAutoPlay() {
                    this.interval = setInterval(() => {
                        this.activeSlide = this.activeSlide === 1 ? 2 : 1;
                    }, 5000);
                },
                resetAutoPlay() {
                    clearInterval(this.interval);
                    this.startAutoPlay();
                }
            }));

            Alpine.data('store', () => ({
                cart: [],
                wishlist: [],
                isCartOpen: false,
                isWishlistOpen: false,

                initStore() {
                    const savedCart = localStorage.getItem('ims_cart');
                    const savedWishlist = localStorage.getItem('ims_wishlist');
                    if (savedCart) this.cart = JSON.parse(savedCart);
                    if (savedWishlist) this.wishlist = JSON.parse(savedWishlist);
                },

                saveCart() {
                    localStorage.setItem('ims_cart', JSON.stringify(this.cart));
                },

                saveWishlist() {
                    localStorage.setItem('ims_wishlist', JSON.stringify(this.wishlist));
                },

                addToCart(id, name, price, photo) {
                    const item = this.cart.find(i => i.id === id);
                    if (item) {
                        item.quantity += 1;
                    } else {
                        this.cart.push({ id, name, price, photo, quantity: 1 });
                    }
                    this.saveCart();
                    this.isCartOpen = true;
                },

                removeFromCart(id) {
                    this.cart = this.cart.filter(i => i.id !== id);
                    this.saveCart();
                },

                updateQuantity(id, change) {
                    const item = this.cart.find(i => i.id === id);
                    if (item) {
                        item.quantity += change;
                        if (item.quantity <= 0) {
                            this.removeFromCart(id);
                        } else {
                            this.saveCart();
                        }
                    }
                },

                get cartTotalItems() {
                    return this.cart.reduce((total, item) => total + item.quantity, 0);
                },

                get cartTotalAmount() {
                    return this.cart.reduce((total, item) => total + (item.price * item.quantity), 0);
                },

                // Wishlist logic
                toggleWishlist(id, name, price, photo) {
                    const index = this.wishlist.findIndex(i => i.id === id);
                    if (index > -1) {
                        this.wishlist.splice(index, 1);
                    } else {
                        this.wishlist.push({ id, name, price, photo });
                    }
                    this.saveWishlist();
                },

                isInWishlist(id) {
                    return this.wishlist.some(i => i.id === id);
                },

                checkoutWhatsApp() {
                    if(this.cart.length === 0) return;
                    let text = "Halo admin IMS Audio, saya ingin memesan:\n\n";
                    this.cart.forEach(item => {
                        text += `- ${item.name} (${item.quantity}x) = Rp ${(item.price * item.quantity).toLocaleString('id-ID')}\n`;
                    });
                    text += `\n*Total: Rp ${this.cartTotalAmount.toLocaleString('id-ID')}*`;
                    
                    const phone = "6281234567890"; // Ganti dengan nomor WhatsApp admin
                    const url = `https://wa.me/${phone}?text=${encodeURIComponent(text)}`;
                    window.open(url, '_blank');
                },

                buyViaWhatsApp(name, price) {
                    let text = `Halo admin IMS Audio, saya tertarik dan ingin membeli produk:\n\n- ${name} (Rp ${price.toLocaleString('id-ID')})\n\nApakah stoknya masih tersedia?`;
                    const phone = "6281234567890"; // Ganti dengan nomor WhatsApp admin
                    const url = `https://wa.me/${phone}?text=${encodeURIComponent(text)}`;
                    window.open(url, '_blank');
                },
                
                selectedProduct: null,
                
                openProductModal(product) {
                    this.selectedProduct = product;
                    document.body.style.overflow = 'hidden';
                },
                
                closeProductModal() {
                    this.selectedProduct = null;
                    document.body.style.overflow = '';
                }
            }));
        });
    </script>
</body>
</html>
