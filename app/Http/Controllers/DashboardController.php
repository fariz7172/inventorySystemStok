<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\WarehouseInventory;
use App\Models\InventoryMovement;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Total Produk Aktif
        $totalProducts = Product::count();

        // Stok Pusat (Total seluruh quantity di warehouse_inventories)
        $totalWarehouseStock = WarehouseInventory::sum('quantity');

        // Stok Menipis (Quantity < 10)
        $lowStockCount = WarehouseInventory::where('quantity', '<', 10)->count();

        // Transfer Cabang Bulan Ini
        $monthlyTransfers = InventoryMovement::where('type', 'transfer')
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('quantity'); // Or count(), depending on if we want total items or total transactions. Let's use sum of quantity.

        // Aktivitas Terbaru
        $recentActivities = InventoryMovement::with(['product', 'toStore'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Data for Chart (Pergerakan Stok 7 Hari Terakhir)
        // Kita hitung total inbound vs transfer (out) per hari
        $last7Days = collect();
        $inboundData = [];
        $outboundData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $dateString = $date->format('Y-m-d');
            $last7Days->push($date->format('d M'));

            $in = InventoryMovement::where('type', 'inbound')
                ->whereDate('created_at', $dateString)
                ->sum('quantity');
            
            $out = InventoryMovement::where('type', 'transfer')
                ->whereDate('created_at', $dateString)
                ->sum('quantity');

            $inboundData[] = $in;
            $outboundData[] = $out;
        }

        return view('dashboard', compact(
            'totalProducts',
            'totalWarehouseStock',
            'lowStockCount',
            'monthlyTransfers',
            'recentActivities',
            'last7Days',
            'inboundData',
            'outboundData'
        ));
    }
}
