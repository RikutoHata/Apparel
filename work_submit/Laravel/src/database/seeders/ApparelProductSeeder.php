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
        $colors = ['red', 'pink', 'orange', 'yellow', 'yellowgreen', 'green', 'lightblue', 'blue', 'purple', 'brown', 'black', 'white'];
        $categories = ApparelCategory::all();

        for ($i = 1; $i <= 10; $i++) {
            $product = ApparelProduct::create([
                'name' => '商品' . $i,
                'image_path' => 'img/apparel/apparel_' . rand(1, 3) . '.jpg',
                'category_id' => $categories->random()->id,
            ]);


            $randomColors = collect($colors)->random(rand(2, 4));

            foreach ($randomColors as $color) {
                foreach ($sizes as $size) {
                    $product->variants()->create([
                        'size' => $size,
                        'color' => $color,
                        'price' => rand(500, 30000),
                        'stock' => rand(0, 20),
                    ]);
                }
            }
        }
    }
}
