@extends('layouts.app')

@section('header_title', 'Ringkasan Inventori')

@section('content')
    <!-- Include ApexCharts for dynamic data visualization -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <!-- Top Section: Stats & Chart -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mb-8">
        
        <!-- Left: Metric Cards (Span 5) -->
        <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 gap-5">
            
            <!-- Card 1 -->
            <div class="group relative bg-white rounded-2xl p-6 border border-slate-200 shadow-md hover:shadow-[0_8px_30px_-10px_rgba(26,115,232,0.15)] transition-all duration-300 overflow-hidden cursor-pointer hover:-translate-y-1">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-blue-50 rounded-full group-hover:scale-150 transition-transform duration-500 ease-out opacity-50 z-0"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-blue-100 text-premiumBlue group-hover:bg-premiumBlue group-hover:text-white transition-colors duration-300">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        <div class="flex items-center gap-1.5 bg-green-50 text-premiumGreen px-2.5 py-1 rounded-full border border-green-100">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                            <span class="text-xs font-bold">12%</span>
                        </div>
                    </div>
                    <h3 class="text-slate-500 text-sm font-medium mb-1">Total Produk Aktif</h3>
                    <p class="text-3xl font-bold text-slate-800 tracking-tight">{{ number_format($totalProducts) }}</p>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="group relative bg-white rounded-2xl p-6 border border-slate-200 shadow-md hover:shadow-[0_8px_30px_-10px_rgba(30,142,62,0.15)] transition-all duration-300 overflow-hidden cursor-pointer hover:-translate-y-1">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-50 rounded-full group-hover:scale-150 transition-transform duration-500 ease-out opacity-50 z-0"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-emerald-100 text-premiumGreen group-hover:bg-premiumGreen group-hover:text-white transition-colors duration-300">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                        </div>
                    </div>
                    <h3 class="text-slate-500 text-sm font-medium mb-1">Stok Pusat</h3>
                    <div class="flex items-baseline gap-1">
                        <p class="text-3xl font-bold text-slate-800 tracking-tight">{{ number_format($totalWarehouseStock) }}</p>
                        <span class="text-sm font-medium text-slate-400">Unit</span>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="group relative bg-white rounded-2xl p-6 border border-slate-200 shadow-md hover:shadow-[0_8px_30px_-10px_rgba(245,158,11,0.15)] transition-all duration-300 overflow-hidden cursor-pointer hover:-translate-y-1">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-amber-50 rounded-full group-hover:scale-150 transition-transform duration-500 ease-out opacity-50 z-0"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-amber-100 text-amber-500 group-hover:bg-amber-500 group-hover:text-white transition-colors duration-300">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <span class="relative flex h-3 w-3">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-3 w-3 bg-amber-500"></span>
                        </span>
                    </div>
                    <h3 class="text-slate-500 text-sm font-medium mb-1">Stok Menipis</h3>
                    <div class="flex items-baseline gap-1">
                        <p class="text-3xl font-bold text-slate-800 tracking-tight">{{ number_format($lowStockCount) }}</p>
                        <span class="text-sm font-medium text-slate-400">Peringatan</span>
                    </div>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="group relative bg-white rounded-2xl p-6 border border-slate-200 shadow-md hover:shadow-[0_8px_30px_-10px_rgba(139,92,246,0.15)] transition-all duration-300 overflow-hidden cursor-pointer hover:-translate-y-1">
                <div class="absolute -right-6 -top-6 w-24 h-24 bg-purple-50 rounded-full group-hover:scale-150 transition-transform duration-500 ease-out opacity-50 z-0"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-purple-100 text-purple-600 group-hover:bg-purple-600 group-hover:text-white transition-colors duration-300">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        </div>
                    </div>
                    <h3 class="text-slate-500 text-sm font-medium mb-1">Transfer Cabang</h3>
                    <div class="flex items-baseline gap-1">
                        <p class="text-3xl font-bold text-slate-800 tracking-tight">{{ number_format($monthlyTransfers) }}</p>
                        <span class="text-sm font-medium text-slate-400">Bulan Ini</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Dynamic Chart (Span 7) -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200 shadow-md p-6 relative overflow-hidden flex flex-col">
            <div class="flex items-center justify-between mb-2">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">Pergerakan Stok (In vs Out)</h3>
                    <p class="text-sm text-slate-400">Statistik 7 hari terakhir</p>
                </div>
                <select class="bg-slate-50 border border-slate-200 text-slate-600 text-sm rounded-lg focus:ring-premiumBlue focus:border-premiumBlue block p-2.5 outline-none cursor-pointer hover:bg-slate-100 transition">
                    <option>7 Hari Terakhir</option>
                    <option>Bulan Ini</option>
                </select>
            </div>
            <!-- The Chart Container -->
            <div id="mainChart" class="flex-1 min-h-[250px] w-full -ml-3 mt-4"></div>
        </div>
    </div>

    <!-- Bottom Section: Detailed Dynamic Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-md overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-100 flex justify-between items-center bg-gradient-to-r from-white to-slate-50/50">
            <div class="flex items-center gap-3">
                <div class="p-2 bg-emerald-100 rounded-lg text-premiumGreen">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-800">Aktivitas Terbaru</h3>
            </div>
            <div class="flex gap-3">
                <div class="relative group">
                    <input type="text" placeholder="Cari SKU atau Nama Barang..." class="pl-11 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:bg-white focus:border-premiumBlue focus:ring-1 focus:ring-premiumBlue w-72 transition-all group-hover:border-slate-300">
                    <svg class="w-4 h-4 text-slate-400 absolute left-4 top-3.5 group-hover:text-premiumBlue transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <button class="flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 transition-colors rounded-xl font-semibold text-sm shadow-sm hover:shadow active:scale-95">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    Filter
                </button>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-500 text-xs uppercase tracking-wider">
                        <th class="px-8 py-5 font-semibold">Produk</th>
                        <th class="px-8 py-5 font-semibold">Tipe Pergerakan</th>
                        <th class="px-8 py-5 font-semibold">Jumlah</th>
                        <th class="px-8 py-5 font-semibold">Lokasi</th>
                        <th class="px-8 py-5 font-semibold">Waktu</th>
                        <th class="px-8 py-5 font-semibold text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($recentActivities as $activity)
                    <tr class="hover:bg-slate-50/80 transition-colors group cursor-pointer">
                        <td class="px-8 py-4">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-slate-100 border border-slate-200 overflow-hidden shrink-0 group-hover:shadow-md transition-shadow">
                                    @if($activity->product && $activity->product->photo)
                                        <img src="{{ asset('storage/' . $activity->product->photo) }}" alt="{{ $activity->product->name }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-6 h-6 m-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-bold text-slate-800 text-base group-hover:text-premiumBlue transition-colors">{{ $activity->product->name ?? 'Produk Dihapus' }}</div>
                                    <div class="text-xs font-medium text-slate-400 mt-0.5">SKU: {{ $activity->product->sku ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-4">
                            @if($activity->type == 'inbound')
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                                <span class="font-bold text-slate-700">Barang Masuk</span>
                            </div>
                            @else
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 15l7-7 7 7"></path></svg>
                                </div>
                                <span class="font-bold text-slate-700">Transfer Keluar</span>
                            </div>
                            @endif
                        </td>
                        <td class="px-8 py-4">
                            <span class="font-black text-slate-800 text-base">+{{ $activity->quantity }}</span> <span class="text-xs text-slate-400 font-medium">Unit</span>
                        </td>
                        <td class="px-8 py-4">
                            @if($activity->type == 'inbound')
                            <div class="font-bold text-slate-700">Gudang Pusat</div>
                            <div class="text-xs text-slate-400">Penerimaan Supplier</div>
                            @else
                            <div class="font-bold text-slate-700">{{ $activity->toStore->name ?? 'Toko Dihapus' }}</div>
                            <div class="text-xs text-slate-400">Pengiriman Cabang</div>
                            @endif
                        </td>
                        <td class="px-8 py-4">
                            <div class="font-semibold text-slate-700">{{ $activity->created_at->format('d M Y') }}</div>
                            <div class="text-xs text-slate-400">{{ $activity->created_at->format('H:i') }} WIB</div>
                        </td>
                        <td class="px-8 py-4 text-right">
                            @if($activity->status == 'completed' || $activity->type == 'inbound')
                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-100">
                                Selesai
                            </span>
                            @elseif($activity->status == 'pending')
                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-600 border border-amber-100">
                                Menunggu
                            </span>
                            @else
                            <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-red-50 text-red-600 border border-red-100">
                                Dibatalkan
                            </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-8 py-10 text-center text-slate-400">
                            <svg class="w-12 h-12 mx-auto mb-3 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <p class="font-medium">Belum ada aktivitas terekam.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination Mockup -->
        <div class="px-8 py-4 border-t border-slate-100 flex items-center justify-between bg-slate-50/30">
            <span class="text-sm text-slate-500">Menampilkan <span class="font-bold text-slate-700">1</span> sampai <span class="font-bold text-slate-700">2</span> dari <span class="font-bold text-slate-700">2</span> data</span>
            <div class="flex gap-1">
                <button class="px-3 py-1.5 border border-slate-200 rounded-lg text-sm font-medium text-slate-400 cursor-not-allowed bg-slate-50">Sebelumnya</button>
                <button class="px-3 py-1.5 border border-slate-200 rounded-lg text-sm font-medium text-slate-600 hover:bg-white bg-slate-50 transition-colors">Selanjutnya</button>
            </div>
        </div>
    </div>

    <!-- Script to render ApexChart -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var options = {
                series: [{
                    name: 'Barang Masuk',
                    data: {!! json_encode($inboundData) !!}
                }, {
                    name: 'Transfer Keluar',
                    data: {!! json_encode($outboundData) !!}
                }],
                chart: {
                    height: 280,
                    type: 'area',
                    fontFamily: 'Inter, sans-serif',
                    toolbar: { show: false },
                    zoom: { enabled: false },
                    animations: {
                        enabled: true,
                        easing: 'easeinout',
                        speed: 800,
                        animateGradually: {
                            enabled: true,
                            delay: 150
                        },
                        dynamicAnimation: {
                            enabled: true,
                            speed: 350
                        }
                    }
                },
                colors: ['#1e8e3e', '#1a73e8'],
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 3 },
                fill: {
                    type: 'gradient',
                    gradient: { shadeIntensity: 1, opacityFrom: 0.35, opacityTo: 0.05, stops: [0, 90, 100] }
                },
                xaxis: {
                    categories: {!! json_encode($last7Days) !!},
                    axisBorder: { show: false },
                    axisTicks: { show: false },
                    labels: {
                        style: {
                            colors: '#94a3b8',
                            fontSize: '12px'
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: '#94a3b8',
                            fontSize: '12px'
                        }
                    }
                },
                grid: {
                    borderColor: '#f1f5f9',
                    strokeDashArray: 4,
                },
                legend: { position: 'top', horizontalAlign: 'right' },
                tooltip: {
                    theme: 'light',
                    y: { formatter: function (val) { return val + " Unit" } }
                }
            };

            var chart = new ApexCharts(document.querySelector("#mainChart"), options);
            chart.render();
        });
    </script>
@endsection
