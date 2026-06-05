<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// 💡 追加：先ほど作った Sale モデルを使えるようにする
use App\Models\Sale;

class SalesController extends Controller
{
    /**
     * ✨ 新設：自動販売機からの購入処理（API）
     */
    public function purchase(Request $request)
    {
        // 1. 自動販売機（画面）から送られてきた「商品ID」を受け取る
        $product_id = $request->input('product_id');

        // ❌ 万が一、商品IDが空っぽで送られてきた時のエラー
        if (!$product_id) {
            return response()->json([
                'success' => false,
                'message' => '商品IDがありません。'
            ], 400);
        }

        // 2. 先ほど作ったSaleモデル（職人さん）を呼び出して、売上と在庫の計算をお願いする！
        $sale = new Sale();
        $result = $sale->purchaseProduct($product_id);

        // 3. 職人さんから返ってきた結果（成功か失敗か）を、自販機にJSONデータでお返事する
        return response()->json($result, $result['status']);
    }
}