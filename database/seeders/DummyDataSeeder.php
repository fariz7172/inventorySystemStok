<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\Store;
use App\Models\InventoryMovement;
use App\Models\StockTransfer;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Category "Elektronik" if not exists
        $category = ProductCategory::firstOrCreate(
            ['name' => 'Elektronik'], 
            ['description' => 'Peralatan Elektronik Audio & Sound System']
        );

        // 2. Define audio brands/types to generate 100 products
        $brands = ['Yamaha', 'JBL', 'Bose', 'Sony', 'Sennheiser', 'Shure', 'Pioneer', 'Behringer', 'Mackie', 'PreSonus', 'AKG', 'Audio-Technica', 'Rode', 'Focusrite', 'Midas', 'QSC', 'Electro-Voice', 'dBTechnologies', 'RCF', 'Martin Audio'];
        $types = ['Mixer', 'Speaker Aktif', 'Speaker Pasif', 'Subwoofer', 'Microphone Wireless', 'Microphone Kabel', 'Power Amplifier', 'Audio Interface', 'Headphone Studio', 'Kabel Audio 10m', 'Stand Mic', 'Equalizer', 'Crossover', 'DI Box', 'Line Array Module'];
        
        $products = [];
        for ($i = 1; $i <= 100; $i++) {
            $brand = $brands[array_rand($brands)];
            $type = $types[array_rand($types)];
            $name = $brand . ' ' . $type . ' Pro Series ' . rand(100, 9999);
            $cost = rand(10, 100) * 50000; // 500k to 5M
            $price = $cost + ($cost * (rand(10, 40) / 100)); // 10-40% margin
            $originalPrice = rand(0, 1) ? $price + ($price * (rand(10, 20) / 100)) : null; // 50% chance of discount
            
            $photo1 = "https://loremflickr.com/600/400/audio,equipment?lock=" . $i;
            $photo2 = "https://loremflickr.com/600/400/sound,system?lock=" . ($i + 100);

            $products[] = [
                'name' => $name,
                'sku' => strtoupper(Str::random(3)) . '-' . rand(1000, 9999),
                'category_id' => $category->id,
                'cost' => $cost,
                'price' => $price,
                'original_price' => $originalPrice,
                'photo' => $photo1,
                'photos' => json_encode([$photo1, $photo2]),
                'description' => "Ini adalah deskripsi dummy untuk produk $name. Alat ini sangat cocok digunakan untuk keperluan panggung, studio rekaman, maupun acara live lainnya. Dilengkapi dengan teknologi terbaru dan material berkualitas tinggi.",
                'shopee_url' => 'https://shopee.co.id/search?keyword=' . urlencode($name),
                'tokopedia_url' => 'https://tokopedia.com/search?q=' . urlencode($name),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        Product::insert($products);
        $productIds = Product::pluck('id')->toArray();

        // 3. Create Stores if they don't exist
        $gudang = Store::firstOrCreate(['name' => 'Gudang Utama'], ['address' => 'Jl. Gudang Pusat No. 1']);
        $toko = Store::firstOrCreate(['name' => 'Toko Cabang A'], ['address' => 'Jl. Toko Utama No. 1']);

        // 4. Inbound 200 data
        $inbounds = [];
        for ($i = 1; $i <= 200; $i++) {
            $inbounds[] = [
                'type' => 'inbound',
                'product_id' => $productIds[array_rand($productIds)],
                'from_store_id' => null,
                'to_store_id' => $gudang->id,
                'quantity' => rand(5, 50),
                'status' => 'completed',
                'created_at' => now()->subDays(rand(1, 30)),
                'updated_at' => now(),
            ];
        }
        InventoryMovement::insert($inbounds);

        // 5. Transfer Data (50 transfers)
        $transfers = [];
        for ($i = 1; $i <= 50; $i++) {
            $transfers[] = [
                'type' => 'transfer',
                'product_id' => $productIds[array_rand($productIds)],
                'from_store_id' => $gudang->id,
                'to_store_id' => $toko->id,
                'quantity' => rand(1, 10),
                'status' => ['pending', 'completed', 'cancelled'][array_rand(['pending', 'completed', 'cancelled'])],
                'created_at' => now()->subDays(rand(1, 30)),
                'updated_at' => now(),
            ];
        }
        InventoryMovement::insert($transfers);
    }
}
