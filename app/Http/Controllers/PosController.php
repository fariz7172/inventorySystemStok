<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Store;
use App\Models\StoreInventory;
use App\Models\InventoryMovement;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    private function getCurrentStore()
    {
        $storeId = session('current_store_id');
        if (!$storeId) {
            $store = Store::first();
            if ($store) {
                session(['current_store_id' => $store->id]);
                return $store;
            }
            return null;
        }
        return Store::find($storeId);
    }

    public function index()
    {
        $store = $this->getCurrentStore();
        if (!$store) {
            return redirect('/')->with('error', 'Belum ada toko yang terdaftar.');
        }

        $products = Product::with('category')->get();
        // Load actual physical items in this store
        $storeItems = \App\Models\ProductItem::where('store_id', $store->id)
            ->where('location', 'store')
            ->get();
            
        // Group items for UI count
        $inventory = StoreInventory::where('store_id', $store->id)->get()->keyBy('product_id');

        return view('pos.index', compact('store', 'products', 'inventory', 'storeItems'));
    }

    public function receipts()
    {
        $store = $this->getCurrentStore();
        if (!$store) {
            return redirect('/')->with('error', 'Belum ada toko yang terdaftar.');
        }

        $transfers = InventoryMovement::with('product')
            ->where('to_store_id', $store->id)
            ->where('type', 'transfer')
            ->where('status', 'pending')
            ->latest()
            ->get();

        return view('pos.receipts', compact('store', 'transfers'));
    }

    public function receiveTransfer(Request $request, $id)
    {
        $movement = InventoryMovement::findOrFail($id);
        
        DB::beginTransaction();
        try {
            // Update movement status
            $movement->update(['status' => 'completed']);

            // Update physical product items from 'transferring' to 'store'
            \App\Models\ProductItem::where('location', 'transferring')
                ->where('store_id', $movement->to_store_id)
                ->where('product_id', $movement->product_id)
                // We update exactly $movement->quantity items (just in case)
                ->limit($movement->quantity)
                ->update(['location' => 'store']);

            // Add to store aggregate inventory
            $inventory = StoreInventory::firstOrCreate(
                ['store_id' => $movement->to_store_id, 'product_id' => $movement->product_id],
                ['quantity' => 0]
            );
            $inventory->increment('quantity', $movement->quantity);

            DB::commit();
            return redirect()->back()->with('success', 'Barang fisik berhasil diterima dan masuk ke stok toko.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menerima barang: ' . $e->getMessage());
        }
    }

    public function checkout(Request $request)
    {
        $store = $this->getCurrentStore();
        $cart = json_decode($request->cart, true);

        if (!$store || empty($cart)) {
            return redirect()->back()->with('error', 'Keranjang kosong atau toko tidak valid.');
        }

        DB::beginTransaction();
        try {
            $totalAmount = 0;
            
            $user = \App\Models\User::firstOrCreate(
                ['email' => 'kasir@toko.com'],
                ['name' => 'Kasir Utama', 'password' => bcrypt('password')]
            );
            
            // Create Sale Record
            $sale = Sale::create([
                'invoice_number' => 'INV-' . strtoupper(uniqid()),
                'store_id' => $store->id,
                'user_id' => $user->id,
                'total_amount' => 0,
                'payment_method' => $request->payment_method ?? 'cash'
            ]);

            foreach ($cart as $item) {
                // $item contains 'id', 'price', 'qty', and 'serials' (array of scanned serial numbers)
                $qty = count($item['serials']);
                if ($qty === 0) continue;

                // Mark the physical items as sold
                $updatedCount = \App\Models\ProductItem::whereIn('unique_barcode', $item['serials'])
                    ->where('location', 'store')
                    ->where('store_id', $store->id)
                    ->update(['location' => 'sold']);

                if ($updatedCount !== $qty) {
                    throw new \Exception("Beberapa serial number untuk {$item['name']} tidak valid atau tidak berada di toko ini.");
                }

                // Decrement Store Aggregate Stock
                $inventory = StoreInventory::where('store_id', $store->id)->where('product_id', $item['id'])->first();
                if ($inventory) {
                    $inventory->decrement('quantity', $qty);
                }

                // Calculate subtotal
                $subtotal = $item['price'] * $qty;
                $totalAmount += $subtotal;

                // Create Sale Item
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['id'],
                    'quantity' => $qty,
                    'unit_price' => $item['price'],
                    'subtotal' => $subtotal
                ]);
            }

            // Update Total
            $sale->update(['total_amount' => $totalAmount]);

            DB::commit();
            return redirect()->route('pos.receipt', $sale->id);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses transaksi: ' . $e->getMessage());
        }
    }

    public function receipt($id)
    {
        $sale = Sale::with(['store', 'items.product', 'user'])->findOrFail($id);
        
        return view('pos.receipt', compact('sale'));
    }

    public function history(Request $request)
    {
        $storeId = $request->query('store_id');
        $search = $request->query('search');
        $stores = Store::all();
        
        if (!$storeId && $stores->isNotEmpty()) {
            return redirect()->route('pos.history', ['store_id' => $stores->first()->id]);
        }
        
        $activeStore = Store::find($storeId);

        $query = Sale::with(['user'])->where('store_id', $storeId);

        if ($search) {
            $query->where('invoice_number', 'like', '%' . $search . '%');
        }

        $sales = $query->orderBy('created_at', 'desc')->get();

        return view('pos.history', compact('sales', 'stores', 'activeStore', 'search'));
    }
}
