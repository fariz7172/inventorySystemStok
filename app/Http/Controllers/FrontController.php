<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductCategory;

class FrontController extends Controller
{
    public function index(Request $request)
    {
        $categories = ProductCategory::all();
        
        $query = Product::with('category')->orderBy('created_at', 'desc');
        
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        $products = $query->paginate(12)->withQueryString();

        return view('front.home', compact('products', 'categories'));
    }
}
