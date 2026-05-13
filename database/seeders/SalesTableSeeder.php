<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sale; // 売上モデルを使う準備

class SalesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1件目の売上データ（例：商品ID 1番のコーラが1個売れた）
        Sale::create([
            'product_id' => 1,
        ]);

        // 2件目の売上データ（例：商品ID 2番のお茶が1個売れた）
        Sale::create([
            'product_id' => 2,
        ]);
    }
}