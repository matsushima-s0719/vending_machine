<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company; // 会社モデルを使う準備

class CompaniesTableSeeder extends Seeder
{
    public function run()
    {
        // 1件目
        Company::create([
            'company_name' => 'サントリー',
            'street_address' => '東京都港区',
            'representative_name' => '鳥井信宏',
        ]);

        // 2件目
        Company::create([
            'company_name' => 'キリン',
            'street_address' => '東京都中野区',
            'representative_name' => '磯崎功典',
        ]);

        // 3件目
        Company::create([
            'company_name' => 'アサヒ',
            'street_address' => '東京都墨田区',
            'representative_name' => '勝木敦志',
        ]);
    }
}