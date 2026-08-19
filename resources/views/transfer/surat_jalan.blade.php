<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Tailwind CSS (CDN for quick preview) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        softGreen: '#e6f4ea',
                        softBlue: '#e8f0fe',
                        premiumBlue: '#1a73e8',
                        premiumGreen: '#1e8e3e'
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* CSS specifically for Half PRS / 1/2 Faktur print (9.5 x 5.5 inches ~ 240mm x 140mm) */
        @media print {
            @page {
                size: 240mm 140mm;
                margin: 4mm;
            }
            body {
                background: white !important;
                -webkit-print-color-adjust: exact;
            }
            .no-print {
                display: none !important;
            }
            .paper-container {
                box-shadow: none !important;
                border: none !important;
                width: 100% !important;
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }
        }
        
        .paper-container {
            width: 100%;
            max-width: 240mm; /* 9.5 inches */
            min-height: 140mm; /* 5.5 inches */
            margin: 0 auto;
            background: white;
            color: #1e293b;
        }
    </style>
</head>
<body class="bg-slate-100 py-4">

    <!-- Action Buttons (Hidden when printing) -->
    <div class="max-w-4xl mx-auto mb-4 flex flex-col sm:flex-row gap-2 no-print px-4">
        <button onclick="window.print()" class="w-full sm:w-auto bg-premiumBlue text-white font-bold py-2 px-4 rounded-lg shadow-sm hover:bg-blue-700 transition-colors flex items-center justify-center gap-2 text-sm">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Print Surat Jalan
        </button>
        <a href="{{ route('transfer.index') }}" class="w-full sm:w-auto bg-white text-slate-700 font-bold py-2 px-4 rounded-lg shadow-sm border border-slate-200 hover:bg-slate-50 transition-colors flex items-center justify-center text-center text-sm">
            Kembali ke Transfer
        </a>
    </div>

    <!-- Surat Jalan Format -->
    <div class="paper-container p-4 sm:p-6 shadow-xl border border-slate-200">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-slate-800 pb-2 mb-3 gap-2">
            <div>
                <h1 class="text-lg sm:text-xl font-black tracking-tight text-slate-800 leading-none">SURAT JALAN</h1>
                <p class="text-[9px] font-bold text-slate-600 mt-1">PT. GUDANG PUSAT INDONESIA</p>
                <p class="text-[8px] text-slate-500">Jl. Raya Pusat Logistik No. 123, Jakarta</p>
            </div>
            <div class="w-full sm:w-auto text-left sm:text-right mt-1 sm:mt-0">
                <div class="inline-block bg-slate-50 px-2 py-1 rounded border border-slate-200 w-full sm:w-auto">
                    <p class="text-[8px] text-slate-500 font-medium leading-none mb-1">NO. DOKUMEN</p>
                    <p class="text-sm font-bold font-mono text-slate-800 leading-none">SJ-{{ str_pad($movement->id, 5, '0', STR_PAD_LEFT) }}</p>
                </div>
            </div>
        </div>

        <!-- Info Section -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-4 mb-4 text-[9px] sm:text-[10px]">
            <div>
                <p class="text-[8px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Tujuan Pengiriman</p>
                <h3 class="text-[11px] font-bold text-slate-800 mb-0.5">{{ $movement->toStore->name }}</h3>
                <p class="text-slate-600 leading-tight">{{ $movement->toStore->address ?? 'Alamat belum diatur' }}</p>
            </div>
            <div>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <p class="text-[8px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Tanggal</p>
                        <p class="font-bold text-slate-800">{{ $movement->created_at->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class="text-[8px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Status</p>
                        @if($movement->status == 'pending')
                        <span class="inline-flex px-1.5 py-0.5 rounded text-[8px] font-bold bg-amber-100 text-amber-800">Menunggu</span>
                        @elseif($movement->status == 'cancelled')
                        <span class="inline-flex px-1.5 py-0.5 rounded text-[8px] font-bold bg-red-100 text-red-800">Batal</span>
                        @else
                        <span class="inline-flex px-1.5 py-0.5 rounded text-[8px] font-bold bg-emerald-100 text-emerald-800">Diterima</span>
                        @endif
                    </div>
                    <div>
                        <p class="text-[8px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Pengirim</p>
                        <p class="font-bold text-slate-800">Gudang</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="mb-4 overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[400px]">
                <thead>
                    <tr class="bg-slate-800 text-white text-[9px] uppercase tracking-wider">
                        <th class="px-2 py-1 font-semibold w-8 text-center rounded-tl">No</th>
                        <th class="px-2 py-1 font-semibold">Nama Barang</th>
                        <th class="px-2 py-1 font-semibold">SKU / Kode</th>
                        <th class="px-2 py-1 font-semibold text-center rounded-tr">Qty</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 border-b border-slate-200">
                    <tr class="text-[10px]">
                        <td class="px-2 py-1.5 text-center text-slate-500 font-medium">1</td>
                        <td class="px-2 py-1.5 font-bold text-slate-800">{{ $movement->product ? $movement->product->name : 'Produk Dihapus' }}</td>
                        <td class="px-2 py-1.5 text-slate-600 font-mono">{{ $movement->product ? $movement->product->sku : '-' }}</td>
                        <td class="px-2 py-1.5 text-center font-bold text-slate-800 bg-slate-50">{{ $movement->quantity }} Pcs</td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if(count($items) > 0)
        <!-- Serial Numbers List -->
        <div class="mb-4">
            <h4 class="text-[9px] font-bold text-slate-800 mb-1.5 border-b border-slate-200 pb-0.5">Rincian Serial Number Fisik (Barcode)</h4>
            <div class="flex flex-wrap gap-1">
                @foreach($items as $item)
                <div class="px-1.5 py-0.5 bg-slate-50 border border-slate-200 rounded text-[8px] font-mono font-bold text-slate-600">
                    {{ $item->unique_barcode }}
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Signatures -->
        <div class="grid grid-cols-3 gap-2 mt-6 sm:mt-10 text-center text-[9px]">
            <div>
                <p class="font-bold text-slate-800 mb-6">Pengirim (Gudang)</p>
                <div class="border-b border-slate-400 mx-6"></div>
                <p class="mt-1 text-slate-500 font-medium">Tanda Tangan</p>
            </div>
            <div>
                <p class="font-bold text-slate-800 mb-6">Ekspedisi / Kurir</p>
                <div class="border-b border-slate-400 mx-6"></div>
                <p class="mt-1 text-slate-500 font-medium">Tanda Tangan</p>
            </div>
            <div>
                <p class="font-bold text-slate-800 mb-6">Penerima (Toko)</p>
                <div class="border-b border-slate-400 mx-6"></div>
                <p class="mt-1 text-slate-500 font-medium">Tanda Tangan</p>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-4 pt-2 border-t border-slate-200 text-[8px] text-slate-400 text-center">
            <p>Dokumen ini adalah bukti serah terima barang. Harap diperiksa sebelum ditandatangani.</p>
        </div>

    </div>

    <!-- Auto trigger print dialog -->
    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        }
    </script>
</body>
</html>
