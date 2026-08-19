@extends('layouts.pos')

@section('title', 'Mesin Kasir (Serial Tracking)')

@section('content')
<div x-data="posSystem()" class="flex w-full h-full">

    <!-- Left Panel: Products Grid -->
    <div class="flex-1 flex flex-col h-full bg-slate-50/50 relative">
        
        <!-- Search & Filter Bar -->
        <div class="p-4 bg-white border-b border-slate-200 shadow-sm flex items-center gap-4 z-10">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <!-- This input is mainly for searching product names manually -->
                <input x-model="searchQuery" type="text" class="block w-full pl-10 pr-3 py-2.5 border border-slate-300 rounded-xl leading-5 bg-slate-50 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 sm:text-sm transition-colors" placeholder="Cari nama produk secara manual...">
            </div>
            
            <button @click="searchQuery = ''" x-show="searchQuery.length > 0" class="p-2.5 bg-slate-100 text-slate-500 hover:text-slate-700 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Global Scanner listener indicator -->
        <div class="absolute top-20 right-4 bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1.5 rounded-full border border-emerald-200 flex items-center gap-2 shadow-sm z-20">
            <span class="relative flex h-2.5 w-2.5">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
            </span>
            Scanner Ready
        </div>

        <!-- Products Grid Scrollable Area -->
        <div class="flex-1 overflow-y-auto p-4 no-scrollbar">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                
                <template x-for="product in filteredProducts" :key="product.id">
                    <div @click="addRandomItemToCart(product)" class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:border-emerald-500/30 transition-all cursor-pointer overflow-hidden group flex flex-col h-full relative" :class="{'opacity-50 pointer-events-none': getAvailableStock(product.id) <= 0}">
                        
                        <!-- Out of stock overlay -->
                        <div x-show="getAvailableStock(product.id) <= 0" class="absolute inset-0 bg-slate-100/50 backdrop-blur-[1px] z-10 flex items-center justify-center">
                            <span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-xs font-bold border border-red-200 shadow-sm">Habis</span>
                        </div>

                        <div class="h-28 bg-slate-100 flex items-center justify-center relative group-hover:bg-emerald-50/50 transition-colors overflow-hidden">
                            <!-- Show image if exists -->
                            <template x-if="product.photo">
                                <img :src="product.photo.startsWith('http') ? product.photo : '{{ asset('storage') }}/' + product.photo" class="w-full h-full object-cover" :alt="product.name">
                            </template>
                            
                            <!-- Show placeholder if no image -->
                            <template x-if="!product.photo">
                                <svg class="w-10 h-10 text-slate-300 group-hover:text-emerald-500/40 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </template>

                            <div class="absolute top-2 right-2 bg-white/90 px-2 py-1 rounded-lg shadow-sm text-xs font-bold text-slate-700">
                                Sisa: <span x-text="getAvailableStock(product.id)" :class="getAvailableStock(product.id) < 5 ? 'text-red-500' : 'text-emerald-600'"></span>
                            </div>
                        </div>
                        <div class="p-3 flex-1 flex flex-col justify-between">
                            <div>
                                <p class="text-xs text-slate-400 mb-1" x-text="product.sku || '-'"></p>
                                <h3 class="text-sm font-bold text-slate-800 leading-tight mb-2 group-hover:text-emerald-600 transition-colors" x-text="product.name"></h3>
                            </div>
                            <p class="text-emerald-600 font-black text-sm" x-text="formatMoney(product.price)"></p>
                        </div>
                    </div>
                </template>

                <!-- Empty State -->
                <div x-show="filteredProducts.length === 0" class="col-span-full py-12 flex flex-col items-center justify-center text-slate-400">
                    <svg class="w-12 h-12 mb-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="font-medium">Produk tidak ditemukan.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Panel: Cart & Checkout -->
    <div class="w-96 bg-white border-l border-slate-200 flex flex-col shadow-xl z-20 shrink-0">
        
        <!-- Cart Header -->
        <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <div>
                <h2 class="font-bold text-slate-800 flex items-center gap-2 leading-none">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Daftar Pembelian
                </h2>
                <p class="text-[10px] font-semibold text-slate-400 mt-1 uppercase tracking-wider">Mendukung Scan Barcode</p>
            </div>
            <button @click="clearCart()" x-show="cart.length > 0" class="text-xs font-bold text-red-500 hover:text-red-700 bg-red-50 px-3 py-1.5 rounded-lg transition-colors border border-red-100">Kosongkan</button>
        </div>

        <!-- Cart Items (Scrollable) -->
        <div class="flex-1 overflow-y-auto p-3 no-scrollbar bg-slate-50/30">
            <template x-if="cart.length === 0">
                <div class="h-full flex flex-col items-center justify-center text-slate-400 p-6 text-center">
                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-10 h-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"></path></svg>
                    </div>
                    <p class="font-bold text-slate-600">Keranjang Masih Kosong</p>
                    <p class="text-xs mt-1 text-slate-400">Silakan tembak barcode pada kemasan barang dengan alat Scanner.</p>
                </div>
            </template>

            <template x-for="(item, index) in cart" :key="item.id">
                <div class="bg-white p-3 rounded-2xl border border-slate-200 shadow-sm mb-3 flex flex-col gap-2 group">
                    <div class="flex justify-between items-start">
                        <div>
                            <h4 class="font-bold text-slate-800 text-sm leading-tight" x-text="item.name"></h4>
                            <p class="text-emerald-600 font-bold text-xs mt-1" x-text="formatMoney(item.price)"></p>
                        </div>
                        <p class="font-black text-slate-800 text-sm" x-text="formatMoney(item.price * item.serials.length)"></p>
                    </div>
                    
                    <div class="mt-2 pt-2 border-t border-slate-100 border-dashed">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Item Fisik (<span x-text="item.serials.length"></span>)</span>
                        </div>
                        <!-- List of scanned serials for this product -->
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="(serial, sIndex) in item.serials" :key="serial">
                                <div class="inline-flex items-center gap-1 bg-slate-100 rounded border border-slate-200 px-1.5 py-0.5 group/serial">
                                    <span class="font-mono text-[10px] font-bold text-slate-600" x-text="serial"></span>
                                    <button @click="removeSerial(index, sIndex)" class="text-slate-400 hover:text-red-500 hover:bg-red-50 rounded">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Checkout Summary Area -->
        <div class="bg-white border-t border-slate-200 p-5 shadow-[0_-10px_15px_-3px_rgba(0,0,0,0.05)] rounded-t-3xl relative z-10">
            
            <div class="flex justify-between items-center mb-2">
                <span class="text-sm font-semibold text-slate-500">Total Unit Fisik</span>
                <span class="text-sm font-bold text-slate-800 bg-slate-100 px-2 py-0.5 rounded" x-text="totalItems() + ' Item'"></span>
            </div>
            
            <div class="flex justify-between items-end mb-5 pt-3 border-t border-slate-100">
                <span class="text-base font-bold text-slate-800">Total Harga</span>
                <span class="text-3xl font-black text-emerald-600 tracking-tight" x-text="formatMoney(totalPrice())"></span>
            </div>

            <!-- Messages -->
            @if(session('success'))
                <div class="mb-4 text-xs font-bold text-emerald-700 bg-emerald-50 p-3 rounded-xl border border-emerald-200 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 text-xs font-bold text-red-700 bg-red-50 p-3 rounded-xl border border-red-200">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('pos.checkout') }}" method="POST" id="checkoutForm">
                @csrf
                <!-- We pass the detailed cart containing the serial numbers -->
                <input type="hidden" name="cart" :value="JSON.stringify(cart)">
                <input type="hidden" name="payment_method" value="cash">
                
                <button type="button" @click="processCheckout" :disabled="cart.length === 0" class="w-full py-4 bg-slate-800 hover:bg-slate-900 text-white rounded-2xl font-bold text-lg shadow-lg shadow-slate-300 transition-all active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Proses Pembayaran
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    // Pass PHP data to Javascript
    const rawProducts = @json($products);
    const rawStoreItems = @json($storeItems); // All physical items in this store
    
    // Create quick lookup maps
    const productsMap = {};
    rawProducts.forEach(p => { productsMap[p.id] = p; });

    document.addEventListener('alpine:init', () => {
        Alpine.data('posSystem', () => ({
            products: rawProducts,
            storeItems: rawStoreItems,
            searchQuery: '',
            cart: [], // Format: { id: 1, name: 'Coklat', price: 10000, serials: ['12131', '14123'] }
            
            get filteredProducts() {
                if (this.searchQuery === '') {
                    return this.products;
                }
                const lowerCaseQuery = this.searchQuery.toLowerCase();
                return this.products.filter(p => {
                    return p.name.toLowerCase().includes(lowerCaseQuery) || 
                           (p.sku && p.sku.toLowerCase().includes(lowerCaseQuery));
                });
            },

            // Check how many items are left in store for this product ID, minus what's currently in the cart
            getAvailableStock(productId) {
                const totalInStore = this.storeItems.filter(item => item.product_id === productId).length;
                const cartItem = this.cart.find(c => c.id === productId);
                const inCart = cartItem ? cartItem.serials.length : 0;
                return totalInStore - inCart;
            },

            // Allows clicking a product card to automatically pick a random available serial number (fallback)
            addRandomItemToCart(product) {
                if (this.getAvailableStock(product.id) <= 0) {
                    alert('Stok fisik produk ini sudah habis di toko!');
                    return;
                }

                // Find a serial number for this product that is NOT already in the cart
                const cartItem = this.cart.find(c => c.id === product.id);
                const usedSerials = cartItem ? cartItem.serials : [];
                
                const availableItem = this.storeItems.find(item => 
                    item.product_id === product.id && !usedSerials.includes(item.unique_barcode)
                );

                if (availableItem) {
                    this.addSerialToCart(availableItem.unique_barcode);
                }
            },

            // Adds a specific scanned serial number to the cart
            addSerialToCart(barcodeStr) {
                // Find if this physical item is in this store
                const physicalItem = this.storeItems.find(item => item.unique_barcode === barcodeStr);
                
                if (!physicalItem) {
                    alert(`Barcode [${barcodeStr}] tidak ditemukan dalam stok toko ini!`);
                    return;
                }

                // Check if already in cart globally
                for (const c of this.cart) {
                    if (c.serials.includes(barcodeStr)) {
                        alert('Barang fisik ini sudah ada di keranjang!');
                        return;
                    }
                }

                const product = productsMap[physicalItem.product_id];
                if(!product) return;

                const existingCartItem = this.cart.find(item => item.id === product.id);
                
                if (existingCartItem) {
                    existingCartItem.serials.push(barcodeStr);
                } else {
                    this.cart.unshift({
                        id: product.id,
                        name: product.name,
                        price: parseFloat(product.price),
                        serials: [barcodeStr]
                    });
                }
                
                // Clear search input in case it was used
                this.searchQuery = '';
            },

            removeSerial(cartIndex, serialIndex) {
                this.cart[cartIndex].serials.splice(serialIndex, 1);
                
                // If no serials left for this product, remove the product from cart
                if (this.cart[cartIndex].serials.length === 0) {
                    this.cart.splice(cartIndex, 1);
                }
            },

            clearCart() {
                if(confirm('Yakin ingin mengosongkan keranjang?')) {
                    this.cart = [];
                }
            },

            totalItems() {
                return this.cart.reduce((total, item) => total + item.serials.length, 0);
            },

            totalPrice() {
                return this.cart.reduce((total, item) => total + (item.price * item.serials.length), 0);
            },

            formatMoney(amount) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(amount);
            },

            processCheckout() {
                if (this.cart.length > 0) {
                    document.getElementById('checkoutForm').submit();
                }
            },
            
            init() {
                // Global barcode scanner listener
                let barcodeString = '';
                let barcodeTimeout;
                
                window.addEventListener('keypress', (e) => {
                    // Ignore if typing in an input field (except body)
                    if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;
                    
                    if (e.key === 'Enter') {
                        if (barcodeString.length > 2) {
                            this.addSerialToCart(barcodeString);
                        }
                        barcodeString = '';
                        return;
                    }

                    barcodeString += e.key;
                    
                    clearTimeout(barcodeTimeout);
                    barcodeTimeout = setTimeout(() => {
                        barcodeString = '';
                    }, 100); // 100ms timeout to detect fast scanning vs manual typing
                });
            }
        }));
    });
</script>
@endsection
