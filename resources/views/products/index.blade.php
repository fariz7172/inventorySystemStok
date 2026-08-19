@extends('layouts.app')

@section('header_title', 'Daftar Produk')

@section('content')
<div x-data="{ 
    showAddModal: false, 
    showEditModal: false, 
    editData: { id: '', sku: '', name: '', price: '', cost: '', category_id: '' } 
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
            <h1 class="text-xl font-bold text-slate-800">Master Data Produk</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola data produk, harga modal, dan harga jual.</p>
        </div>
        <div class="flex gap-2">
            <button @click="showAddModal = true" class="inline-flex items-center gap-2 px-5 py-2.5 bg-premiumBlue text-white font-semibold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 hover:shadow-blue-300 transition-all active:scale-95 text-sm">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Produk
            </button>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-md overflow-hidden">
        <div class="px-8 py-5 border-b border-slate-100 flex justify-between items-center bg-gradient-to-r from-white to-slate-50/50">
            <div class="relative group">
                <input type="text" placeholder="Cari SKU atau Nama..." class="pl-11 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:bg-white focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue w-72 transition-all group-hover:border-slate-300">
                <svg class="w-4 h-4 text-slate-400 absolute left-4 top-2.5 group-hover:text-premiumBlue transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-500 text-xs uppercase tracking-wider">
                        <th class="px-8 py-5 font-semibold w-16">Foto</th>
                        <th class="px-8 py-5 font-semibold">SKU</th>
                        <th class="px-8 py-5 font-semibold">Nama Produk</th>
                        <th class="px-8 py-5 font-semibold">Kategori</th>
                        <th class="px-8 py-5 font-semibold">Harga Jual</th>
                        <th class="px-8 py-5 font-semibold">Marketplace</th>
                        <th class="px-8 py-5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($products as $product)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="px-8 py-4">
                            @if($product->photo)
                            <img src="{{ Str::startsWith($product->photo, 'http') ? $product->photo : asset('storage/' . $product->photo) }}" alt="{{ $product->name }}" class="w-12 h-12 rounded-lg object-cover border border-slate-200 shadow-sm">
                            @else
                            <div class="w-12 h-12 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-300">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            @endif
                        </td>
                        <td class="px-8 py-4 font-medium text-slate-600">{{ $product->sku ?? '-' }}</td>
                        <td class="px-8 py-4 font-bold text-slate-800">{{ $product->name }}</td>
                        <td class="px-8 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                {{ $product->category ? $product->category->name : 'Tanpa Kategori' }}
                            </span>
                        </td>
                        <td class="px-8 py-4 font-bold text-premiumGreen">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </td>
                        <td class="px-8 py-4">
                            <div class="flex items-center gap-2">
                                @if($product->shopee_url)
                                    <a href="{{ $product->shopee_url }}" target="_blank" class="w-8 h-8 rounded-full bg-orange-100 text-orange-500 flex items-center justify-center hover:bg-orange-500 hover:text-white transition-colors" title="Buka di Shopee">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                    </a>
                                @endif
                                @if($product->tokopedia_url)
                                    <a href="{{ $product->tokopedia_url }}" target="_blank" class="w-8 h-8 rounded-full bg-green-100 text-green-500 flex items-center justify-center hover:bg-green-500 hover:text-white transition-colors" title="Buka di Tokopedia">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                    </a>
                                @endif
                                @if(!$product->shopee_url && !$product->tokopedia_url)
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-8 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button @click='editData = { id: {{ $product->id }}, sku: {{ json_encode((string)$product->sku) }}, name: {{ json_encode((string)$product->name) }}, price: {{ $product->price }}, original_price: {{ $product->original_price ?: "null" }}, cost: {{ $product->cost }}, category_id: {{ $product->category_id }}, shopee_url: {{ json_encode((string)$product->shopee_url) }}, tokopedia_url: {{ json_encode((string)$product->tokopedia_url) }}, description: {{ json_encode((string)$product->description) }} }; showEditModal = true' class="p-2 text-slate-400 hover:text-amber-500 hover:bg-amber-50 rounded-lg transition-colors">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </button>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-8 py-10 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 mb-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                <p class="text-base font-medium">Belum ada data produk.</p>
                                <p class="text-sm mt-1">Gunakan tombol 'Tambah Produk' untuk membuat produk pertama Anda.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($products->hasPages())
        <div class="px-8 py-5 border-t border-slate-100 bg-slate-50/30">
            {{ $products->links() }}
        </div>
        @endif
    </div>

    <!-- Add Modal -->
    <div x-show="showAddModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div x-show="showAddModal" x-transition.opacity class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="showAddModal = false"></div>
            </div>
            
            <div x-show="showAddModal" x-transition.scale.origin.bottom class="relative text-left transition-all transform bg-white rounded-2xl shadow-xl w-full sm:max-w-2xl border border-slate-100 z-10 mx-auto">
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="bg-white px-6 pt-5 pb-4 sm:p-6 sm:pb-4 text-left">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="flex items-center justify-center w-10 h-10 bg-blue-50 rounded-full">
                                <svg class="w-5 h-5 text-premiumBlue" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-800">Tambah Produk Baru</h3>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="mb-4">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Produk <span class="text-red-500">*</span></label>
                                <input type="text" name="name" required class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue text-sm">
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">SKU (Barcode)</label>
                                <input type="text" name="sku" class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue text-sm">
                            </div>
                            <div class="mb-4 sm:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                                <select name="category_id" required class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue text-sm bg-white">
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Harga Modal <span class="text-red-500">*</span></label>
                                <input type="number" name="cost" required min="0" class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue text-sm">
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Harga Asli (Coret) (Opsional)</label>
                                <input type="number" name="original_price" min="0" class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue text-sm">
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Harga Jual / Diskon (Rp) <span class="text-red-500">*</span></label>
                                <input type="number" name="price" required min="0" class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue text-sm bg-slate-50 focus:bg-white transition-colors">
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Tautan Shopee (Opsional)</label>
                                <input type="url" name="shopee_url" placeholder="https://shopee.co.id/..." class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue text-sm">
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Tautan Tokopedia (Opsional)</label>
                                <input type="url" name="tokopedia_url" placeholder="https://tokopedia.com/..." class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue text-sm">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi Produk (Opsional)</label>
                                <textarea name="description" rows="3" class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue text-sm bg-slate-50 focus:bg-white transition-colors" placeholder="Deskripsi singkat mengenai fitur atau spesifikasi alat..."></textarea>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Foto Produk (Bisa lebih dari 1)</label>
                                <input type="file" name="photos[]" multiple accept="image/*" class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue text-sm bg-slate-50 focus:bg-white transition-colors">
                                <p class="text-[10px] text-slate-500 mt-1">Format: JPG, PNG, WEBP (Otomatis dikonversi ke WebP). Anda bisa menyeleksi beberapa foto sekaligus.</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50/50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse rounded-b-2xl border-t border-slate-100">
                        <button type="submit" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-premiumBlue text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-premiumBlue sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                            Simpan Data
                        </button>
                        <button type="button" @click="showAddModal = false" class="mt-3 w-full inline-flex justify-center rounded-xl border border-slate-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-slate-700 hover:bg-slate-50 focus:outline-none sm:mt-0 sm:w-auto sm:text-sm transition-colors">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div x-show="showEditModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div x-show="showEditModal" x-transition.opacity class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="showEditModal = false"></div>
            </div>
            
            <div x-show="showEditModal" x-transition.scale.origin.bottom class="relative text-left transition-all transform bg-white rounded-2xl shadow-xl w-full sm:max-w-2xl border border-slate-100 z-10 mx-auto">
                <form :action="'{{ url('products') }}/' + editData.id" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="bg-white px-6 pt-5 pb-4 sm:p-6 sm:pb-4 text-left">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="flex items-center justify-center w-10 h-10 bg-amber-50 rounded-full">
                                <svg class="w-5 h-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-800">Edit Produk</h3>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="mb-4">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Produk <span class="text-red-500">*</span></label>
                                <input type="text" name="name" x-model="editData.name" required class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue text-sm">
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">SKU (Barcode)</label>
                                <input type="text" name="sku" x-model="editData.sku" class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue text-sm">
                            </div>
                            <div class="mb-4 sm:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori <span class="text-red-500">*</span></label>
                                <select name="category_id" x-model="editData.category_id" required class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue text-sm bg-white">
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Harga Modal <span class="text-red-500">*</span></label>
                                <input type="number" name="cost" x-model="editData.cost" required min="0" class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue text-sm bg-slate-50 focus:bg-white transition-colors">
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Harga Asli (Coret) (Opsional)</label>
                                <input type="number" name="original_price" x-model="editData.original_price" min="0" class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue text-sm">
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Harga Jual / Diskon (Rp) <span class="text-red-500">*</span></label>
                                <input type="number" name="price" x-model="editData.price" required min="0" class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue text-sm bg-slate-50 focus:bg-white transition-colors">
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Tautan Shopee (Opsional)</label>
                                <input type="url" name="shopee_url" x-model="editData.shopee_url" placeholder="https://shopee.co.id/..." class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue text-sm">
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Tautan Tokopedia (Opsional)</label>
                                <input type="url" name="tokopedia_url" x-model="editData.tokopedia_url" placeholder="https://tokopedia.com/..." class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue text-sm">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi Produk (Opsional)</label>
                                <textarea name="description" x-model="editData.description" rows="3" class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue text-sm bg-slate-50 focus:bg-white transition-colors" placeholder="Deskripsi singkat mengenai fitur atau spesifikasi alat..."></textarea>
                            </div>
                            <div class="mb-4 sm:col-span-2">
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Ganti Foto Produk (Bisa lebih dari 1)</label>
                                <input type="file" name="photos[]" multiple accept="image/*" class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:outline-none focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue text-sm bg-slate-50 focus:bg-white transition-colors">
                                <p class="text-[10px] text-slate-500 mt-1">Biarkan kosong jika tidak ingin mengubah foto. Jika Anda mengunggah foto baru, seluruh foto lama akan dihapus. Anda bisa menyeleksi beberapa foto sekaligus.</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-slate-50/50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse rounded-b-2xl border-t border-slate-100">
                        <button type="submit" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-amber-500 text-base font-medium text-white hover:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-amber-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                            Update Data
                        </button>
                        <button type="button" @click="showEditModal = false" class="mt-3 w-full inline-flex justify-center rounded-xl border border-slate-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-slate-700 hover:bg-slate-50 focus:outline-none sm:mt-0 sm:w-auto sm:text-sm transition-colors">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
