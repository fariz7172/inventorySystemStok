@extends('layouts.app')

@section('header_title', 'Penerimaan Gudang (Inbound)')

@section('content')
<div x-data="{ 
    showAddModal: false,
    scannedSku: '',
    selectedProductId: '',
    scannedSerial: '',
    serialList: [],
    
    productsData: @js($products->map(function($p) { return ['id' => $p->id, 'sku' => $p->sku, 'name' => $p->name]; })),
    
    handleSkuScan() {
        if(!this.scannedSku) return;
        const p = this.productsData.find(prod => prod.sku === this.scannedSku);
        if (p) {
            this.selectedProductId = p.id;
            // focus to serial input
            setTimeout(() => this.$refs.serialInput.focus(), 100);
        } else {
            alert('Barcode SKU tidak dikenali di sistem!');
        }
        this.scannedSku = '';
    },
    
    handleSerialScan() {
        if(!this.scannedSerial) return;
        if(this.serialList.includes(this.scannedSerial)) {
            alert('Serial number ini sudah di-scan!');
        } else {
            this.serialList.unshift(this.scannedSerial);
        }
        this.scannedSerial = '';
    },
    
    removeSerial(index) {
        this.serialList.splice(index, 1);
    }
}">
    
    <!-- Flash Messages -->
    @if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl flex items-center gap-3 shadow-sm">
        <svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <span class="font-medium text-sm">{{ session('success') }}</span>
    </div>
    @endif
    
    @if(session('error') || $errors->any())
    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl flex items-center gap-3 shadow-sm">
        <svg class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <span class="font-medium text-sm">
            {{ session('error') ?? $errors->first() }}
        </span>
    </div>
    @endif
    
    <!-- Header Area -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Barang Masuk ke Gudang (Serial Number Tracking)</h1>
            <p class="text-sm text-slate-500 mt-1">Catat penerimaan stok fisik dari supplier ke gudang pusat dengan memindai Serial/Barcode per item.</p>
        </div>
        <button @click="showAddModal = true; setTimeout(() => $refs.skuInput.focus(), 200);" class="inline-flex items-center gap-2 px-5 py-2.5 bg-emerald-600 text-white font-semibold rounded-xl shadow-lg shadow-emerald-200 hover:bg-emerald-700 hover:shadow-emerald-300 transition-all active:scale-95 text-sm">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
            Catat Barang Masuk
        </button>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-500">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase">Total Varian Tersedia</p>
                <p class="text-2xl font-bold text-slate-800">{{ $warehouseStocks->where('quantity', '>', 0)->count() }} <span class="text-sm font-medium text-slate-400 normal-case">Produk</span></p>
            </div>
        </div>
        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-premiumBlue">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase">Total Stok Fisik Gudang</p>
                <p class="text-2xl font-bold text-slate-800">{{ number_format($warehouseStocks->sum('quantity'), 0, ',', '.') }} <span class="text-sm font-medium text-slate-400 normal-case">Unit</span></p>
            </div>
        </div>
        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-500">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase">Aktivitas Inbound Hari Ini</p>
                <p class="text-2xl font-bold text-slate-800">{{ $movements->where('created_at', '>=', now()->startOfDay())->count() }} <span class="text-sm font-medium text-slate-400 normal-case">Transaksi</span></p>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-md overflow-hidden">
        <div class="px-8 py-5 border-b border-slate-100 flex justify-between items-center bg-gradient-to-r from-white to-slate-50/50">
            <h2 class="font-bold text-slate-800">Daftar Stok Fisik di Gudang Pusat</h2>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-500 text-xs uppercase tracking-wider">
                        <th class="px-8 py-5 font-semibold">Produk</th>
                        <th class="px-8 py-5 font-semibold">Kategori</th>
                        <th class="px-8 py-5 font-semibold text-center">Total Fisik di Gudang</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($warehouseStocks as $stock)
                    @if($stock->quantity > 0)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="px-8 py-4">
                            <div class="font-bold text-slate-800">{{ $stock->product ? $stock->product->name : 'Produk Dihapus' }}</div>
                            @if($stock->product && $stock->product->sku)
                            <div class="text-xs font-medium text-slate-400 mt-0.5">SKU: {{ $stock->product->sku }}</div>
                            @endif
                        </td>
                        <td class="px-8 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                {{ $stock->product && $stock->product->category ? $stock->product->category->name : '-' }}
                            </span>
                        </td>
                        <td class="px-8 py-4 text-center">
                            <span class="inline-flex items-center gap-1.5 font-bold text-premiumBlue bg-blue-50 px-4 py-1.5 rounded-lg border border-blue-100">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                {{ $stock->quantity }} Unit
                            </span>
                        </td>
                    </tr>
                    @endif
                    @empty
                    <tr>
                        <td colspan="3" class="px-8 py-10 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 mb-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                <p class="text-base font-medium">Belum ada barang di Gudang Pusat.</p>
                                <p class="text-sm mt-1">Gunakan tombol 'Catat Barang Masuk' untuk menambahkan stok fisik.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Inbound Modal -->
    <div x-show="showAddModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div x-show="showAddModal" x-transition.opacity class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="showAddModal = false"></div>
            </div>
            
            <div x-show="showAddModal" x-transition.scale.origin.bottom class="relative text-left transition-all transform bg-white rounded-2xl shadow-xl w-full sm:max-w-lg border border-slate-100 flex flex-col max-h-[90vh] z-10 mx-auto">
                <form action="{{ route('inbound.store') }}" method="POST" class="flex flex-col h-full">
                    @csrf
                    <div class="bg-white px-6 pt-5 pb-4 sm:p-6 sm:pb-4 text-left flex-1 overflow-y-auto no-scrollbar">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="flex items-center justify-center w-10 h-10 bg-emerald-50 rounded-full shrink-0">
                                <svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-800 leading-tight">Form Inbound (Serial/Barcode)</h3>
                                <p class="text-xs text-slate-500 mt-1">Sistem akan mencatat item fisik secara unik.</p>
                            </div>
                        </div>
                        
                        <div class="space-y-5">
                            
                            <!-- Step 1: Identify Product by SKU -->
                            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="flex items-center justify-center w-5 h-5 rounded-full bg-premiumBlue text-white text-xs font-bold">1</span>
                                    <h4 class="font-bold text-sm text-slate-700">Tentukan Produk (SKU)</h4>
                                </div>
                                <div class="space-y-3 pl-7">
                                    <div class="relative">
                                        <input type="text" x-ref="skuInput" x-model="scannedSku" @keydown.enter.prevent="handleSkuScan" placeholder="Scan Barcode Identitas Produk (SKU)..." class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 text-sm bg-white shadow-inner">
                                    </div>
                                    <select name="product_id" x-model="selectedProductId" required class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 text-sm bg-white font-medium text-slate-700">
                                        <option value="">-- Atau Pilih Produk Manual --</option>
                                        @foreach($products as $product)
                                        <option value="{{ $product->id }}">{{ $product->name }} (SKU: {{ $product->sku ?? '-' }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Step 2: Scan Serial Numbers -->
                            <div x-show="selectedProductId" x-transition class="bg-emerald-50/50 p-4 rounded-xl border border-emerald-100">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center gap-2">
                                        <span class="flex items-center justify-center w-5 h-5 rounded-full bg-emerald-500 text-white text-xs font-bold">2</span>
                                        <h4 class="font-bold text-sm text-slate-700">Scan Serial Number Fisik Barang</h4>
                                    </div>
                                    <span class="text-xs font-bold bg-emerald-100 text-emerald-700 px-2.5 py-1 rounded-md" x-text="serialList.length + ' Item'"></span>
                                </div>
                                <div class="space-y-3 pl-7">
                                    <div class="relative">
                                        <input type="text" x-ref="serialInput" x-model="scannedSerial" @keydown.enter.prevent="handleSerialScan" placeholder="Tembak Barcode Unik tiap bungkus disini..." class="w-full px-4 py-2 pr-20 border border-emerald-300 rounded-xl focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500 text-sm bg-white shadow-inner font-mono text-emerald-800 font-bold">
                                        <button type="button" @click="handleSerialScan" class="absolute right-2 top-1.5 px-3 py-1 bg-emerald-100 text-emerald-700 rounded-lg text-xs font-bold hover:bg-emerald-200 transition-colors">Tambah</button>
                                    </div>
                                    
                                    <!-- Hidden input to submit array to Laravel -->
                                    <template x-for="(serial, index) in serialList" :key="serial">
                                        <input type="hidden" name="serial_numbers[]" :value="serial">
                                    </template>

                                    <!-- Scanned List Preview -->
                                    <div class="mt-3 border border-emerald-100 rounded-xl bg-white overflow-hidden max-h-48 overflow-y-auto">
                                        <ul class="divide-y divide-slate-100">
                                            <template x-for="(serial, index) in serialList" :key="serial">
                                                <li class="px-3 py-2 text-sm flex justify-between items-center hover:bg-slate-50">
                                                    <div class="flex items-center gap-2">
                                                        <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                        <span class="font-mono text-slate-700 font-medium" x-text="serial"></span>
                                                    </div>
                                                    <button type="button" @click="removeSerial(index)" class="text-red-400 hover:text-red-600 p-1 rounded transition-colors">
                                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </li>
                                            </template>
                                            <li x-show="serialList.length === 0" class="px-3 py-4 text-center text-xs text-slate-400 font-medium italic">
                                                Belum ada barang yang di-scan.
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="bg-slate-50/50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse rounded-b-2xl border-t border-slate-100 shrink-0">
                        <button type="submit" :disabled="!selectedProductId || serialList.length === 0" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-emerald-600 text-base font-medium text-white hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                            Simpan Inbound
                        </button>
                        <button type="button" @click="showAddModal = false" class="mt-3 w-full inline-flex justify-center rounded-xl border border-slate-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500 sm:mt-0 sm:w-auto sm:text-sm transition-colors">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
