<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB; // 🌟 DB操作のために追加

// classの開きカッコ { は改行する
class Company extends Model
{
    use HasFactory;

    // functionの開きカッコ { は改行せず、前にスペースを記述
    public function getList() {
        // companiesテーブルからすべてのメーカーを取得する
        return DB::table('companies')->get();
    }
}