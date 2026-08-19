@extends('layouts.pos')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="h-full bg-slate-50 p-6 flex flex-col">
    
    <div class="mb-6 flex justify-between items-end">
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight mb-1">Riwayat Transaksi</h1>
            <p class="text-sm text-slate-500">Menampilkan daftar penjualan di <span class="font-bold text-premiumBlue">{{ $activeStore ? $activeStore->name : 'Semua Toko' }}</span></p>
        </div>
        
        <form action="{{ route('pos.history') }}" method="GET" class="relative group">
            <input type="hidden" name="store_id" value="{{ $activeStore ? $activeStore->id : '' }}">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. Invoice..." class="pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 w-64 shadow-sm">
            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            <button type="submit" class="hidden"></button>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden flex-1 flex flex-col">
        <div class="overflow-x-auto flex-1">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                        <th class="px-6 py-4">Tanggal Transaksi</th>
                        <th class="px-6 py-4">No. Invoice</th>
                        <th class="px-6 py-4">Total Belanja</th>
                        <th class="px-6 py-4">Metode Pembayaran</th>
                        <th class="px-6 py-4">Kasir</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($sales as $sale)
                    <tr class="hover:bg-emerald-50/30 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="font-semibold text-slate-700">{{ $sale->created_at->format('d M Y') }}</div>
                            <div class="text-xs text-slate-400 mt-0.5">{{ $sale->created_at->format('H:i') }} WIB</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-mono font-bold text-premiumBlue">{{ $sale->invoice_number }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-bold text-emerald-600">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex px-2 py-1 bg-slate-100 text-slate-600 rounded text-xs font-bold uppercase tracking-widest border border-slate-200">
                                {{ $sale->payment_method }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs">
                                    {{ substr($sale->user->name ?? 'K', 0, 1) }}
                                </div>
                                <span class="font-medium text-slate-700">{{ $sale->user->name ?? 'Kasir Utama' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('pos.receipt', $sale->id) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-slate-200 text-slate-600 hover:text-emerald-600 hover:border-emerald-200 hover:bg-emerald-50 rounded-lg text-xs font-bold transition-all shadow-sm">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                Lihat Struk
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3">
                                <svg class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <h3 class="text-slate-500 font-medium mb-1">Belum ada transaksi</h3>
                            <p class="text-xs text-slate-400">Toko ini belum melakukan penjualan apapun.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Mock Pagination -->
        <div class="p-4 border-t border-slate-100 bg-slate-50/50 text-right">
            <span class="text-xs font-semibold text-slate-400">Total Transaksi: {{ count($sales) }}</span>
        </div>
    </div>
</div>
@endsection
