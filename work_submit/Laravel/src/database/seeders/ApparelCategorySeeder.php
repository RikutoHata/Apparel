<?php

namespace Database\Seeders;

use App\Models\ApparelCategory;
use Illuminate\Database\Seeder;

class ApparelCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories=['woman','man','kids'];
        foreach($categories as $category) {
            ApparelCategory::create([
                'name'=>$category,
            ]);
        }
    }
}
