<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // 🌟 DB操作のために追加

// classの開きカッコ { は改行する（規約）
class CompanySeeder extends Seeder
{
    // functionの開きカッコ { は改行せず、前にスペースを記述（規約）
    public function run() {
        DB::table('companies')->insert([
            ['name' => 'コカ・コーラ'],
            ['name' => 'サントリー'],
            ['name' => '伊藤園'],
        ]);
    }
}