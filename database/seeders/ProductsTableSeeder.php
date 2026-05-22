<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('products')->insert([
            [
                'product_name' => 'コーラ', // ⭕️ product_name に修正
                'price' => 130,
                'stock' => 10,
                'company_id' => 1,
                'comment' => '喉越し爽やか',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => 'お茶', // ⭕️ product_name に修正
                'price' => 130,
                'stock' => 6,
                'company_id' => 2,
                'comment' => 'すっきり緑茶',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'product_name' => '水', // ⭕️ product_name に修正
                'price' => 110,
                'stock' => 6,
                'company_id' => 3,
                'comment' => '天然水',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}