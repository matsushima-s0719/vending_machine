<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; // 🌟 Sale から Product に変更！

class VendingMachineController extends Controller
{
   public function create() {
        // メーカー（会社）のリストをデータベースから取得
        $companies = \Illuminate\Support\Facades\DB::table('companies')->get();
        
        // 新規登録画面（Bladeファイル）を表示し、メーカー一覧データを渡す
        return view('product_register', compact('companies')); // 🌟 ここを書き換えました！
    }
}