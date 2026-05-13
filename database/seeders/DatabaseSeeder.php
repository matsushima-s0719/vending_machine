<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // ここで各シーダーを呼び出します（後で使います）
        $this->call([
            CompaniesTableSeeder::class,
            ProductsTableSeeder::class,
            SalesTableSeeder::class,
        ]);
    }
}
