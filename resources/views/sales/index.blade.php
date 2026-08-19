@extends('layouts.app')

@section('header_title', 'Laporan Penjualan')

@section('content')
<div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden flex flex-col h-[calc(100vh-140px)]">
    <!-- Header -->
    <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center bg-gradient-to-r from-white to-slate-50/50">
        <div class="flex items-center gap-3">
            <div class="p-2 bg-emerald-100 rounded-lg text-premiumGreen">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-slate-800">Semua Transaksi</h3>
                <div class="flex items-center gap-3 mt-0.5">
                    <p class="text-xs text-slate-500">Daftar penjualan dari seluruh cabang toko</p>
                    <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                    <p class="text-xs font-bold text-emerald-600">Total Pendapatan: Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <form action="{{ route('sales.index') }}" method="GET" class="flex gap-3">
            <div class="relative group">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. Invoice..." class="pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:bg-white focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue w-64 transition-all">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <select name="store_id" class="bg-slate-50 border border-slate-200 text-slate-600 text-sm rounded-xl focus:ring-premiumBlue focus:border-premiumBlue block px-4 py-2.5 outline-none cursor-pointer hover:bg-slate-100 transition" onchange="this.form.submit()">
                <option value="">Semua Toko Cabang</option>
                @foreach($stores as $store)
                    <option value="{{ $store->id }}" {{ $storeId == $store->id ? 'selected' : '' }}>{{ $store->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="hidden"></button>
        </form>
    </div>

    <!-- Table -->
    <div class="flex-1 overflow-y-auto">
        <table class="w-full text-left border-collapse">
            <thead class="sticky top-0 z-10 bg-slate-50/90 backdrop-blur-sm border-b border-slate-200">
                <tr class="text-slate-500 text-xs font-bold uppercase tracking-wider">
                    <th class="px-8 py-5">Toko Cabang</th>
                    <th class="px-8 py-5">No. Invoice</th>
                    <th class="px-8 py-5">Total Transaksi</th>
                    <th class="px-8 py-5">Metode Pembayaran</th>
                    <th class="px-8 py-5">Kasir</th>
                    <th class="px-8 py-5">Waktu Transaksi</th>
                    <th class="px-8 py-5 text-right">Struk</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($sales as $sale)
                <tr class="hover:bg-slate-50 transition-colors group">
                    <td class="px-8 py-4">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <span class="font-bold text-slate-700">{{ $sale->store->name ?? 'Toko Dihapus' }}</span>
                        </div>
                    </td>
                    <td class="px-8 py-4 font-mono font-bold text-premiumBlue">{{ $sale->invoice_number }}</td>
                    <td class="px-8 py-4 font-bold text-emerald-600">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                    <td class="px-8 py-4">
                        <span class="inline-flex px-2 py-1 bg-slate-100 text-slate-600 rounded text-xs font-bold uppercase tracking-widest border border-slate-200">
                            {{ $sale->payment_method }}
                        </span>
                    </td>
                    <td class="px-8 py-4">
                        <span class="font-medium text-slate-700">{{ $sale->user->name ?? 'Kasir Utama' }}</span>
                    </td>
                    <td class="px-8 py-4">
                        <div class="font-semibold text-slate-700">{{ $sale->created_at->format('d M Y') }}</div>
                        <div class="text-xs text-slate-400">{{ $sale->created_at->format('H:i') }} WIB</div>
                    </td>
                    <td class="px-8 py-4 text-right">
                        <a href="{{ route('pos.receipt', $sale->id) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-slate-200 text-slate-600 hover:text-emerald-600 hover:border-emerald-200 hover:bg-emerald-50 rounded-lg text-xs font-bold transition-all shadow-sm">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                            Struk
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-8 py-16 text-center">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h3 class="text-slate-500 font-medium mb-1">Belum ada transaksi</h3>
                        <p class="text-xs text-slate-400">Pilih toko yang berbeda atau tunggu transaksi masuk.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="p-4 border-t border-slate-100 bg-slate-50 flex items-center justify-between text-sm">
        <div class="text-slate-500">
            Total Transaksi: <span class="font-bold text-slate-700">{{ $sales->total() }}</span>
        </div>
        <div>
            {{ $sales->links() }}
        </div>
    </div>
</div>
@endsection
