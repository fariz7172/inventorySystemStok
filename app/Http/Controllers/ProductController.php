<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);
        $categories = ProductCategory::all();
        return view('products.index', compact('products', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:product_categories,id',
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:50|unique:products,sku',
            'original_price' => 'nullable|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'shopee_url' => 'nullable|url|max:255',
            'tokopedia_url' => 'nullable|url|max:255',
            'tokopedia_url' => 'nullable|url|max:255',
            'photos' => 'nullable|array',
            'photos.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->except(['photo', 'photos']);
        
        if ($request->hasFile('photos')) {
            $processedPhotos = [];
            foreach ($request->file('photos') as $file) {
                $processedPhotos[] = $this->processSinglePhoto($file);
            }
            if (count($processedPhotos) > 0) {
                $data['photo'] = $processedPhotos[0];
                $data['photos'] = $processedPhotos;
            }
        }

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'category_id' => 'required|exists:product_categories,id',
            'name' => 'required|string|max:255',
            'sku' => 'nullable|string|max:50|unique:products,sku,' . $product->id,
            'original_price' => 'nullable|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'shopee_url' => 'nullable|url|max:255',
            'tokopedia_url' => 'nullable|url|max:255',
            'tokopedia_url' => 'nullable|url|max:255',
            'photos' => 'nullable|array',
            'photos.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->except(['photo', 'photos']);
        
        if ($request->hasFile('photos')) {
            // Delete old photos
            if ($product->photos) {
                foreach ($product->photos as $old) {
                    if (file_exists(public_path('storage/' . $old))) {
                        @unlink(public_path('storage/' . $old));
                    }
                }
            } else if ($product->photo && file_exists(public_path('storage/' . $product->photo))) {
                @unlink(public_path('storage/' . $product->photo));
            }
            
            $processedPhotos = [];
            foreach ($request->file('photos') as $file) {
                $processedPhotos[] = $this->processSinglePhoto($file);
            }
            if (count($processedPhotos) > 0) {
                $data['photo'] = $processedPhotos[0];
                $data['photos'] = $processedPhotos;
            }
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    private function processSinglePhoto($file)
    {
        $extension = $file->getClientOriginalExtension();
        $image = null;
        
        $realPath = $file->getRealPath();
        
        if (in_array(strtolower($extension), ['jpg', 'jpeg'])) {
            $image = @imagecreatefromjpeg($realPath);
        } elseif (strtolower($extension) == 'png') {
            $image = @imagecreatefrompng($realPath);
            if ($image) {
                imagepalettetotruecolor($image);
                imagealphablending($image, true);
                imagesavealpha($image, true);
            }
        } elseif (strtolower($extension) == 'webp') {
            $image = @imagecreatefromwebp($realPath);
        }

        if ($image) {
            $filename = 'product_' . time() . '_' . uniqid() . '.webp';
            $dir = public_path('storage/products');
            
            if (!file_exists($dir)) {
                mkdir($dir, 0777, true);
            }
            
            $path = $dir . '/' . $filename;
            imagewebp($image, $path, 80);
            imagedestroy($image);
            
            return 'products/' . $filename;
        }
        
        // Fallback if GD fails (e.g. store normally)
        $path = $file->store('products', 'public');
        return $path;
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
