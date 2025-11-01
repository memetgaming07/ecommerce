<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder {
    public function run() {
        $cat = Category::firstOrCreate(['name'=>'Umum','slug'=>'umum']);

        Product::create([
            'category_id'=>$cat->id,
            'name'=>'Contoh Produk 1',
            'slug'=>'contoh-produk-1',
            'description'=>'Deskripsi produk contoh 1',
            'price'=>50000,
            'stock'=>10,
            'image'=>null,
            'is_active'=>true,
        ]);

        Product::create([
            'category_id'=>$cat->id,
            'name'=>'Contoh Produk 2',
            'slug'=>'contoh-produk-2',
            'description'=>'Deskripsi produk contoh 2',
            'price'=>150000,
            'stock'=>5,
            'is_active'=>true,
        ]);
         $this->call(ProductSeeder::class);
    }
}
