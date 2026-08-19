@extends('layouts.app')

@section('header_title', 'Daftar Outlet (Toko)')

@section('content')
<div x-data="{ 
    showAddModal: false, 
    showEditModal: false, 
    editData: { id: '', name: '', address: '' } 
}">
    
    <!-- Flash Messages -->
    @if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl flex items-center gap-3 shadow-sm">
        <svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <span class="font-medium text-sm">{{ session('success') }}</span>
    </div>
    @endif
    
    <!-- Header Area -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Manajemen Toko (Outlet)</h1>
            <p class="text-sm text-slate-500 mt-1">Kelola cabang toko yang akan menerima barang dari gudang.</p>
        </div>
        <button @click="showAddModal = true" class="inline-flex items-center gap-2 px-5 py-2.5 bg-premiumBlue text-white font-semibold rounded-xl shadow-lg shadow-blue-200 hover:bg-blue-700 hover:shadow-blue-300 transition-all active:scale-95 text-sm">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            Tambah Toko
        </button>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-500 text-xs uppercase tracking-wider">
                        <th class="px-8 py-5 font-semibold w-16 text-center">No</th>
                        <th class="px-8 py-5 font-semibold">Nama Toko</th>
                        <th class="px-8 py-5 font-semibold">Alamat</th>
                        <th class="px-8 py-5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($stores as $index => $store)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="px-8 py-4 text-center text-slate-400 font-medium">{{ $index + 1 }}</td>
                        <td class="px-8 py-4 font-bold text-slate-800 group-hover:text-premiumBlue transition-colors">{{ $store->name }}</td>
                        <td class="px-8 py-4 text-slate-500">{{ $store->address ?? '-' }}</td>
                        <td class="px-8 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button @click="editData = { id: {{ $store->id }}, name: '{{ addslashes($store->name) }}', address: '{{ addslashes($store->address) }}' }; showEditModal = true" class="p-2 text-slate-400 hover:text-amber-500 hover:bg-amber-50 rounded-lg transition-colors">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-10 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 mb-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                <p class="text-base font-medium">Belum ada data Outlet Toko.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Modal -->
    <div x-show="showAddModal" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div x-show="showAddModal" x-transition.opacity class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" @click="showAddModal = false"></div>
            </div>
            
            <div x-show="showAddModal" x-transition.scale.origin.bottom class="relative text-left transition-all transform bg-white rounded-2xl shadow-xl w-full sm:max-w-lg border border-slate-100 z-10 mx-auto">
                <form action="{{ route('stores.store') }}" method="POST">
                    @csrf
                    <div class="bg-white px-6 pt-5 pb-4 sm:p-6 sm:pb-4 text-left">
                        <h3 class="text-lg font-bold text-slate-800 mb-4">Tambah Toko Baru</h3>
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Toko</label>
                            <input type="text" name="name" required class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue outline-none">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Alamat Toko</label>
                            <textarea name="address" rows="3" class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue outline-none"></textarea>
                        </div>
                    </div>
                    <div class="bg-slate-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse rounded-b-2xl border-t border-slate-100">
                        <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-premiumBlue text-white font-medium rounded-xl hover:bg-blue-700 sm:ml-3">Simpan</button>
                        <button type="button" @click="showAddModal = false" class="mt-3 sm:mt-0 w-full sm:w-auto px-4 py-2 bg-white text-slate-700 font-medium rounded-xl border border-slate-300 hover:bg-slate-50">Batal</button>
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
            
            <div x-show="showEditModal" x-transition.scale.origin.bottom class="relative text-left transition-all transform bg-white rounded-2xl shadow-xl w-full sm:max-w-lg border border-slate-100 z-10 mx-auto">
                <form :action="'{{ url('stores') }}/' + editData.id" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="bg-white px-6 pt-5 pb-4 sm:p-6 sm:pb-4 text-left">
                        <h3 class="text-lg font-bold text-slate-800 mb-4">Edit Toko</h3>
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Toko</label>
                            <input type="text" name="name" x-model="editData.name" required class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue outline-none">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Alamat Toko</label>
                            <textarea name="address" x-model="editData.address" rows="3" class="w-full px-4 py-2 border border-slate-300 rounded-xl focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue outline-none"></textarea>
                        </div>
                    </div>
                    <div class="bg-slate-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse rounded-b-2xl border-t border-slate-100">
                        <button type="submit" class="w-full sm:w-auto px-4 py-2 bg-amber-500 text-white font-medium rounded-xl hover:bg-amber-600 sm:ml-3">Update</button>
                        <button type="button" @click="showEditModal = false" class="mt-3 sm:mt-0 w-full sm:w-auto px-4 py-2 bg-white text-slate-700 font-medium rounded-xl border border-slate-300 hover:bg-slate-50">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
