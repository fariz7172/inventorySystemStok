<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function index()
    {
        $stores = Store::latest()->get();
        return view('stores.index', compact('stores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string'
        ]);

        Store::create($request->all());

        return redirect()->route('stores.index')->with('success', 'Toko/Cabang berhasil ditambahkan.');
    }

    public function update(Request $request, Store $store)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string'
        ]);

        $store->update($request->all());

        return redirect()->route('stores.index')->with('success', 'Toko/Cabang berhasil diperbarui.');
    }

    public function destroy(Store $store)
    {
        $store->delete();
        return redirect()->route('stores.index')->with('success', 'Toko/Cabang berhasil dihapus.');
    }
}
