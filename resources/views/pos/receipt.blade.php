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
        /* CSS specifically for thermal printer (approx 80mm) */
        @media print {
            body {
                background: white !important;
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .receipt-container {
                box-shadow: none !important;
                border: none !important;
                width: 100% !important;
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }
        }
        
        .receipt-container {
            width: 80mm;
            margin: 0 auto;
            background: white;
            font-family: 'Courier New', Courier, monospace; /* Monospace is best for receipts */
            color: #000;
        }
        
        /* Dashed border for visual separation */
        .dashed-line {
            border-bottom: 1px dashed #000;
            margin: 8px 0;
        }
    </style>
</head>
<body class="bg-slate-100 py-10">

    <!-- Action Buttons (Hidden when printing) -->
    <div class="max-w-sm mx-auto mb-6 flex gap-3 no-print">
        <button onclick="window.print()" class="flex-1 bg-slate-800 text-white font-bold py-3 px-4 rounded-xl shadow-lg hover:bg-slate-900 transition-colors flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
            Print Struk
        </button>
        <a href="{{ route('pos.index') }}" class="bg-white text-slate-700 font-bold py-3 px-4 rounded-xl shadow-sm border border-slate-200 hover:bg-slate-50 transition-colors flex items-center justify-center">
            Kembali
        </a>
    </div>

    <!-- Receipt Format -->
    <div class="receipt-container p-6 shadow-xl border border-slate-200">
        
        <!-- Header -->
        <div class="text-center mb-4">
            <h1 class="text-xl font-black mb-1">{{ $sale->store->name ?? 'TOKO KITA' }}</h1>
            <p class="text-[11px] leading-snug">{{ $sale->store->address ?? 'Alamat Toko Belum Diatur' }}</p>
        </div>

        <div class="dashed-line"></div>

        <!-- Meta -->
        <div class="text-[11px] mb-2 space-y-1">
            <div class="flex justify-between">
                <span>Tanggal</span>
                <span>{{ $sale->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="flex justify-between">
                <span>No. Invoice</span>
                <span>{{ $sale->invoice_number }}</span>
            </div>
            <div class="flex justify-between">
                <span>Kasir</span>
                <span>{{ $sale->user->name ?? 'Kasir Utama' }}</span>
            </div>
        </div>

        <div class="dashed-line"></div>

        <!-- Items -->
        <div class="text-[12px] mb-4">
            <table class="w-full">
                <tbody>
                    @foreach($sale->items as $item)
                    <tr>
                        <td colspan="2" class="pb-1 font-bold">{{ $item->product->name ?? 'Produk Dihapus' }}</td>
                    </tr>
                    <tr>
                        <td class="pb-2 align-top">{{ $item->quantity }} x {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td class="pb-2 align-top text-right">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="dashed-line"></div>

        <!-- Totals -->
        <div class="text-[12px] font-bold space-y-1 mb-4">
            <div class="flex justify-between">
                <span>TOTAL BELANJA</span>
                <span>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span>PEMBAYARAN ({{ strtoupper($sale->payment_method) }})</span>
                <span>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="dashed-line"></div>

        <!-- Footer -->
        <div class="text-center mt-6 text-[11px]">
            <p class="font-bold mb-1">TERIMA KASIH</p>
            <p>Barang yang sudah dibeli tidak<br>dapat ditukar/dikembalikan.</p>
        </div>

    </div>

    <!-- Auto trigger print dialog for Kasir convenience -->
    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        }
    </script>
</body>
</html>
