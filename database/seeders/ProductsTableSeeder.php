<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product; // 商品モデルを使う準備

class ProductsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1件目の商品：コーラ
        Product::create([
            'product_name' => 'コーラ',
            'price' => 130,
            'stock' => 10,
            'company_id' => 1, // サントリーと紐付け
            'comment' => '喉越し爽やか',
        ]);

        // 2件目の商品：お茶
        Product::create([
            'product_name' => 'お茶',
            'price' => 130,
            'stock' => 6,
            'company_id' => 2, // キリンと紐付け
            'comment' => '香りの良いお茶',
        ]);

        // 3件目の商品：水
        Product::create([
            'product_name' => '水',
            'price' => 110,
            'stock' => 6,
            'company_id' => 3, // アサヒと紐付け
            'comment' => '天然水です',
        ]);
    }
}
