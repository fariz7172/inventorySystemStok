<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Store;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $storeId = $request->query('store_id');
        $search = $request->query('search');
        $stores = Store::all();

        $query = Sale::with(['store', 'user']);

        if ($storeId) {
            $query->where('store_id', $storeId);
        }

        if ($search) {
            $query->where('invoice_number', 'like', '%' . $search . '%');
        }

        $totalRevenue = (clone $query)->sum('total_amount');
        
        $sales = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();

        return view('sales.index', compact('sales', 'stores', 'storeId', 'totalRevenue', 'search'));
    }
}
