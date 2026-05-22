<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // 🌟 DB操作のために追加

// classの開きカッコ { は改行する
class ProductSeeder extends Seeder
{
    // functionの開きカッコ { は改行せず、前にスペースを記述
    public function run() {
        DB::table('products')->insert([
            // company_id は先ほど登録したメーカー（1:コカ・コーラ、2:サントリー、3:伊藤園）に対応しています
            ['name' => 'コーラ', 'price' => 130, 'stock' => 10, 'company_id' => 1],
            ['name' => 'お茶', 'price' => 130, 'stock' => 6, 'company_id' => 3],
            ['name' => '水', 'price' => 110, 'stock' => 6, 'company_id' => 2],
        ]);
    }
}