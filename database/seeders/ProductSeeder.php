<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('vi_VN');
        $categoryIds = Category::pluck('id')->all();

        if ($categoryIds === []) {
            $this->command?->warn('Chua co category — chay CategorySeeder truoc.');
            return;
        }

        // Khuyến nghị phiếu: seed trước 8 SP cố định (SKU chuỗi MiniShop),
        // rồi random thêm — xem Phiếu 08. Ví dụ vòng Faker:
        for ($i = 0; $i < 20; $i++) {
            Product::create([
                'category_id' => $faker->randomElement($categoryIds),
                'sku' => strtoupper($faker->unique()->bothify('FZ-##??')),
                'name' => $faker->words(3, true),
                'price' => $faker->numberBetween(100000, 9000000),
                'qty' => $faker->numberBetween(1, 15),
                'description' => $faker->sentence(12),
            ]);
        }
    }
}
