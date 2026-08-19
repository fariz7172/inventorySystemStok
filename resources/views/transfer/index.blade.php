@extends('layouts.app')

@section('header_title', 'Transfer Barang ke Toko (Surat Jalan)')

@section('content')
<div x-data="{ 
    showAddModal: false,
    scannedSerial: '',
    serialList: [],
    
    // All physical items currently in the warehouse
    productItems: @js($productItems->map(function($item) {
        return [
            'unique_barcode' => $item->unique_barcode,
            'product_id' => $item->product_id,
            'product_name' => $item->product->name,
            'sku' => $item->product->sku
        ];
    })),
    
    products: @js($products->map(function($p) { return ['id' => $p->id, 'name' => $p->name]; })),
    selectedFilterProductId: '',
    
    get availableItemsForFilter() {
        if (!this.selectedFilterProductId) return [];
        return this.productItems.filter(item => 
            item.product_id == this.selectedFilterProductId && 
            !this.serialList.find(s => s.unique_barcode === item.unique_barcode)
        );
    },
    
    addFromFilter(item) {
        this.serialList.unshift(item);
    },
    
    handleSerialScan() {
        if(!this.scannedSerial) return;
        
        // Check if already in list
        if(this.serialList.find(s => s.unique_barcode === this.scannedSerial)) {
            alert('Serial number ini sudah di-scan untuk dikirim!');
            this.scannedSerial = '';
            return;
        }

        // Check if item exists in warehouse
        const item = this.productItems.find(i => i.unique_barcode === this.scannedSerial);
        if (item) {
            this.serialList.unshift(item);
        } else {
            alert('Serial Number tidak ditemukan di Gudang Pusat! Pastikan barang ini memang ada di gudang.');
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
            <h1 class="text-xl font-bold text-slate-800">Transfer Stok ke Toko (Scan Fisik)</h1>
            <p class="text-sm text-slate-500 mt-1">Buat Surat Jalan dengan memindai Serial Number fisik setiap barang yang dimasukkan ke kardus.</p>
        </div>
        <button @click="showAddModal = true; setTimeout(() => $refs.serialInput.focus(), 200);" class="inline-flex items-center gap-2 px-5 py-2.5 bg-premiumBlue text-white font-semibold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 hover:shadow-blue-300 transition-all active:scale-95 text-sm">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
            Buat Pengiriman Baru
        </button>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-md overflow-hidden">
        <div class="px-8 py-5 border-b border-slate-100 flex justify-between items-center bg-gradient-to-r from-white to-slate-50/50">
            <h2 class="font-bold text-slate-800">Riwayat Pengiriman (Surat Jalan)</h2>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-500 text-xs uppercase tracking-wider">
                        <th class="px-8 py-5 font-semibold">Waktu Dibuat</th>
                        <th class="px-8 py-5 font-semibold">Tujuan Cabang</th>
                        <th class="px-8 py-5 font-semibold">Produk</th>
                        <th class="px-8 py-5 font-semibold text-center">Jml Dikirim</th>
                        <th class="px-8 py-5 font-semibold text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($movements as $transfer)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="px-8 py-4">
                            <div class="font-medium text-slate-800">{{ $transfer->created_at->format('d M Y') }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $transfer->created_at->format('H:i') }} WIB</div>
                        </td>
                        <td class="px-8 py-4">
                            <div class="font-bold text-slate-800 text-base">{{ $transfer->toStore->name ?? '-' }}</div>
                            <div class="text-xs font-medium text-slate-400 mt-0.5">{{ $transfer->toStore->address ?? '-' }}</div>
                        </td>
                        <td class="px-8 py-4">
                            <div class="font-bold text-slate-800">{{ $transfer->product->name ?? 'Produk Dihapus' }}</div>
                            <div class="text-xs font-medium text-slate-400 mt-0.5">SKU: {{ $transfer->product->sku ?? '-' }}</div>
                        </td>
                        <td class="px-8 py-4 text-center">
                            <span class="font-bold text-slate-700 bg-slate-100 px-3 py-1 rounded-lg">
                                {{ $transfer->quantity }} Unit
                            </span>
                        </td>
                        <td class="px-8 py-4 text-right">
                            @if($transfer->status == 'pending')
                                <div class="flex items-center justify-end gap-3">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        Menunggu
                                    </span>
                                    <a href="{{ route('transfer.surat-jalan', $transfer->id) }}" class="text-xs font-bold text-premiumBlue hover:text-blue-800 bg-blue-50 hover:bg-blue-100 px-3 py-1 rounded-md border border-blue-200 transition-colors" title="Print Surat Jalan">
                                        Print SJ
                                    </a>
                                    <form action="{{ route('transfer.cancel', $transfer->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pengiriman ini? Stok fisik akan dikembalikan ke Gudang Pusat.')">
                                        @csrf
                                        <button type="submit" class="text-xs font-bold text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 px-3 py-1 rounded-md border border-red-200 transition-colors">Batal</button>
                                    </form>
                                </div>
                            @elseif($transfer->status == 'cancelled')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-red-50 text-red-600 border border-red-200">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    Dibatalkan
                                </span>
                            @else
                                <div class="flex items-center justify-end gap-3">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Sudah Diterima
                                    </span>
                                    <a href="{{ route('transfer.surat-jalan', $transfer->id) }}" class="text-xs font-bold text-slate-500 hover:text-slate-800 bg-slate-50 hover:bg-slate-100 px-3 py-1 rounded-md border border-slate-200 transition-colors" title="Lihat Surat Jalan">
                                        Lihat SJ
                                    </a>
                                </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-10 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 mb-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                <p class="text-base font-medium">Belum ada riwayat transfer barang.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($movements->hasPages())
        <div class="px-8 py-5 border-t border-slate-100 bg-slate-50/30">
            {{ $movements->links() }}
        </div>
        @endif
    </div>

    <!-- Add Transfer Modal -->
    <div x-show="showAddModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div x-show="showAddModal" x-transition.opacity class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="showAddModal = false"></div>
            </div>
            
            <div x-show="showAddModal" x-transition.scale.origin.bottom class="relative text-left transition-all transform bg-white rounded-2xl shadow-xl w-full sm:max-w-lg border border-slate-100 flex flex-col max-h-[90vh] z-10 mx-auto">
                <form action="{{ route('transfer.store') }}" method="POST" class="flex flex-col h-full">
                    @csrf
                    <div class="bg-white px-6 pt-5 pb-4 sm:p-6 sm:pb-4 text-left flex-1 overflow-y-auto no-scrollbar">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="flex items-center justify-center w-10 h-10 bg-blue-50 rounded-full shrink-0">
                                <svg class="w-5 h-5 text-premiumBlue" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-slate-800 leading-tight">Transfer Fisik ke Toko</h3>
                                <p class="text-xs text-slate-500 mt-1">Scan Serial Number fisik setiap barang.</p>
                            </div>
                        </div>
                        
                        <div class="space-y-5">
                            
                            <!-- Step 1: Destination Store -->
                            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Tujuan Cabang (Outlet) <span class="text-red-500">*</span></label>
                                @if($stores->count() > 0)
                                <select name="store_id" required class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue text-sm bg-white font-medium text-slate-700">
                                    <option value="">-- Pilih Cabang --</option>
                                    @foreach($stores as $store)
                                    <option value="{{ $store->id }}">{{ $store->name }} - {{ $store->address }}</option>
                                    @endforeach
                                </select>
                                @else
                                <div class="p-3 bg-red-50 border border-red-200 rounded-xl text-sm text-red-600">
                                    Anda belum memiliki cabang. Silakan tambahkan cabang terlebih dahulu.
                                </div>
                                @endif
                            </div>

                            <!-- Step 2: Scan Serial Numbers -->
                            <div class="bg-blue-50/50 p-4 rounded-xl border border-blue-100">
                                <div class="flex items-center justify-between mb-3">
                                    <h4 class="font-bold text-sm text-slate-700">Scan Serial Number</h4>
                                    <span class="text-xs font-bold bg-blue-100 text-premiumBlue px-2.5 py-1 rounded-md" x-text="serialList.length + ' Item'"></span>
                                </div>
                                <div class="space-y-3">
                                    <div class="relative">
                                        <input type="text" x-ref="serialInput" x-model="scannedSerial" @keydown.enter.prevent="handleSerialScan" placeholder="Tembak Barcode item disini..." class="w-full px-4 py-2 pr-20 border border-blue-300 rounded-xl focus:outline-none focus:border-premiumBlue focus:ring-2 focus:ring-premiumBlue text-sm bg-white shadow-inner font-mono text-premiumBlue font-bold">
                                        <button type="button" @click="handleSerialScan" class="absolute right-2 top-1.5 px-3 py-1 bg-blue-100 text-premiumBlue rounded-lg text-xs font-bold hover:bg-blue-200 transition-colors">Tambah</button>
                                    </div>
                                    
                                    <!-- Manual Fallback Filter -->
                                    <div class="mt-4 pt-4 border-t border-blue-200/50">
                                        <label class="block text-xs font-semibold text-blue-800 mb-2">Pilih Manual Tanpa Scanner (Opsional)</label>
                                        <select x-model="selectedFilterProductId" class="w-full px-3 py-2 border border-blue-200 rounded-lg focus:outline-none focus:border-premiumBlue text-sm bg-white font-medium text-slate-700 mb-2">
                                            <option value="">-- Filter Berdasarkan Produk --</option>
                                            <template x-for="product in products" :key="product.id">
                                                <option :value="product.id" x-text="product.name"></option>
                                            </template>
                                        </select>
                                        
                                        <!-- Available items list -->
                                        <div x-show="selectedFilterProductId" class="bg-white border border-blue-100 rounded-lg p-2 max-h-32 overflow-y-auto">
                                            <div class="grid grid-cols-2 gap-2">
                                                <template x-for="item in availableItemsForFilter" :key="item.unique_barcode">
                                                    <div @click="addFromFilter(item)" class="cursor-pointer group flex items-center justify-between p-2 bg-slate-50 hover:bg-blue-50 border border-slate-100 hover:border-blue-200 rounded transition-colors">
                                                        <span class="font-mono text-xs font-bold text-slate-600 group-hover:text-premiumBlue" x-text="item.unique_barcode"></span>
                                                        <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-premiumBlue" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                                    </div>
                                                </template>
                                                <div x-show="availableItemsForFilter.length === 0" class="col-span-2 text-center text-xs text-slate-400 py-2 italic">
                                                    Semua stok fisik produk ini sudah masuk keranjang / kosong.
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Hidden inputs to submit array to Laravel -->
                                    <template x-for="(item, index) in serialList" :key="item.unique_barcode">
                                        <input type="hidden" name="serial_numbers[]" :value="item.unique_barcode">
                                    </template>

                                    <!-- Scanned List Preview -->
                                    <div class="mt-3 border border-blue-100 rounded-xl bg-white overflow-hidden max-h-48 overflow-y-auto">
                                        <ul class="divide-y divide-slate-100">
                                            <template x-for="(item, index) in serialList" :key="item.unique_barcode">
                                                <li class="px-3 py-2 text-sm flex justify-between items-center hover:bg-slate-50">
                                                    <div>
                                                        <div class="font-bold text-slate-800" x-text="item.product_name"></div>
                                                        <div class="flex items-center gap-1.5 mt-0.5">
                                                            <svg class="w-3.5 h-3.5 text-premiumBlue" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                                            <span class="font-mono text-slate-500 text-xs font-medium" x-text="item.unique_barcode"></span>
                                                        </div>
                                                    </div>
                                                    <button type="button" @click="removeSerial(index)" class="text-red-400 hover:text-red-600 p-2 rounded-lg transition-colors hover:bg-red-50">
                                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </li>
                                            </template>
                                            <li x-show="serialList.length === 0" class="px-3 py-6 text-center text-xs text-slate-400 font-medium italic">
                                                Belum ada barang fisik yang dimasukkan ke kardus pengiriman.
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="bg-slate-50/50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse rounded-b-2xl border-t border-slate-100 shrink-0">
                        <button type="submit" :disabled="serialList.length === 0 || {{ $stores->count() == 0 ? 'true' : 'false' }}" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-premiumBlue text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-premiumBlue sm:ml-3 sm:w-auto sm:text-sm transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                            Proses Transfer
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
