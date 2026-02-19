<?php

namespace Database\Seeders;

use App\Models\ApparelCategory;
use App\Models\ApparelProduct;
use App\Models\ApparelImage;
use Illuminate\Database\Seeder;

class ApparelProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $sizes = ['S', 'M', 'L', 'XL'];
        $colors = ['red', 'pink', 'orange', 'yellow', 'yellow-green', 'green', 'light-blue', 'blue', 'purple', 'brown', 'black', 'white'];
        $categories = ApparelCategory::all();

        for ($i = 1; $i <= 10; $i++) {
            $product = ApparelProduct::create([
                'name' => '商品' . $i,
                'price' => rand(500, 30000),
                'size' => $sizes[array_rand($sizes)],
                'color' => $colors[array_rand($colors)],
                'image_path' => 'img/apparel/apparel_' . rand(1, 3) . '.jpg',
                'category_id' => $categories->random()->id,
            ]);
            
        }
    }
}
