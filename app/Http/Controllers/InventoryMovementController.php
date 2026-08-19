<?php

namespace App\Http\Controllers;

use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\WarehouseInventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryMovementController extends Controller
{
    public function inboundIndex()
    {
        $products = Product::all();
        $movements = InventoryMovement::with('product')
                        ->where('type', 'inbound')
                        ->latest()
                        ->paginate(10);
        
        // Let's also grab current warehouse stock for reference
        $warehouseStocks = WarehouseInventory::with('product')->get()->keyBy('product_id');

        return view('inbound.index', compact('products', 'movements', 'warehouseStocks'));
    }

    public function inboundStore(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'serial_numbers' => 'required|array|min:1',
            'serial_numbers.*' => 'required|string|unique:product_items,unique_barcode',
        ]);

        $quantity = count($request->serial_numbers);

        DB::beginTransaction();
        try {
            // Create movement log
            InventoryMovement::create([
                'product_id' => $request->product_id,
                'type' => 'inbound',
                'quantity' => $quantity,
                'status' => 'completed',
            ]);

            // Create each unique product item
            foreach ($request->serial_numbers as $serial) {
                \App\Models\ProductItem::create([
                    'product_id' => $request->product_id,
                    'unique_barcode' => $serial,
                    'location' => 'warehouse',
                ]);
            }

            // Update warehouse aggregate inventory for fast lookups
            $inventory = WarehouseInventory::firstOrCreate(
                ['product_id' => $request->product_id],
                ['quantity' => 0]
            );
            $inventory->increment('quantity', $quantity);

            DB::commit();
            return redirect()->route('inbound.index')->with('success', $quantity . ' Unit barang berhasil ditambahkan ke stok Gudang Pusat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function transferIndex()
    {
        $products = Product::all();
        $stores = \App\Models\Store::all();
        $warehouseStocks = WarehouseInventory::all()->keyBy('product_id');
        $productItems = \App\Models\ProductItem::with('product')->where('location', 'warehouse')->get();
        $movements = InventoryMovement::with(['product', 'toStore'])->where('type', 'transfer')->latest()->paginate(10);

        return view('transfer.index', compact('products', 'stores', 'warehouseStocks', 'movements', 'productItems'));
    }

    public function transferStore(Request $request)
    {
        $request->validate([
            'store_id' => 'required|exists:stores,id',
            'serial_numbers' => 'required|array|min:1',
            'serial_numbers.*' => 'required|string|exists:product_items,unique_barcode',
        ]);

        DB::beginTransaction();
        try {
            // Group the serial numbers by product to create movement logs and adjust aggregate stocks
            $items = \App\Models\ProductItem::whereIn('unique_barcode', $request->serial_numbers)->get();
            $groupedByProduct = $items->groupBy('product_id');

            foreach ($groupedByProduct as $productId => $productItemsList) {
                $quantity = $productItemsList->count();

                // 1. Check Warehouse Stock (just to be safe)
                $warehouseInventory = WarehouseInventory::where('product_id', $productId)->first();
                if (!$warehouseInventory || $warehouseInventory->quantity < $quantity) {
                    throw new \Exception("Stok gudang tidak mencukupi untuk salah satu produk.");
                }

                // 2. Decrement aggregate warehouse stock
                $warehouseInventory->decrement('quantity', $quantity);

                // 3. Create Transfer Movement Log (Pending)
                $movement = InventoryMovement::create([
                    'product_id' => $productId,
                    'to_store_id' => $request->store_id,
                    'type' => 'transfer',
                    'quantity' => $quantity,
                    'status' => 'pending',
                ]);

                // 4. Update Product Items to 'transferring'
                foreach ($productItemsList as $item) {
                    $item->update([
                        'location' => 'transferring',
                        'store_id' => $request->store_id, // destination
                        // I will add movement_id to product_items later if needed, but not necessary right now
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('transfer.index')->with('success', count($request->serial_numbers) . ' Unit barang fisik berhasil dikirim ke toko.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses transfer: ' . $e->getMessage());
        }
    }

    public function cancelTransfer($id)
    {
        $movement = InventoryMovement::findOrFail($id);

        if ($movement->status !== 'pending' || $movement->type !== 'transfer') {
            return redirect()->back()->with('error', 'Hanya transfer yang berstatus Menunggu Diterima yang dapat dibatalkan.');
        }

        DB::beginTransaction();
        try {
            $movement->update(['status' => 'cancelled']);

            // Revert aggregate stock
            $inventory = WarehouseInventory::where('product_id', $movement->product_id)->first();
            if ($inventory) {
                $inventory->increment('quantity', $movement->quantity);
            }

            // Revert physical items to warehouse
            \App\Models\ProductItem::where('location', 'transferring')
                ->where('store_id', $movement->to_store_id)
                ->where('product_id', $movement->product_id)
                ->limit($movement->quantity)
                ->update([
                    'location' => 'warehouse',
                    'store_id' => null
                ]);

            DB::commit();
            return redirect()->back()->with('success', 'Transfer berhasil dibatalkan. Barang telah dikembalikan ke stok gudang pusat.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal membatalkan transfer: ' . $e->getMessage());
        }
    }

    public function suratJalan($id)
    {
        $movement = InventoryMovement::with(['product', 'toStore'])->findOrFail($id);

        if ($movement->type !== 'transfer') {
            abort(404);
        }

        // Ambil item yang ditransfer secara perkiraan (karena tidak ada foreign key per-movement di product_item)
        $items = \App\Models\ProductItem::where('location', 'transferring')
            ->where('store_id', $movement->to_store_id)
            ->where('product_id', $movement->product_id)
            // Limit based on movement quantity but we might just fetch all if we assume one pending transfer per product
            ->limit($movement->quantity)
            ->get();

        return view('transfer.surat_jalan', compact('movement', 'items'));
    }
}
