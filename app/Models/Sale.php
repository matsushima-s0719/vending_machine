<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// 💡 追加：商品の在庫を減らすために Product モデルも使えるようにします
use App\Models\Product;

class Sale extends Model
{
    use HasFactory;

    public function getAllProducts() {
        return $this->all();
    }

    /**
     * ✨ 新設：自動販売機での購入処理（売上登録 ＆ 在庫減算）
     * * @param int $product_id 購入された商品のID
     * @return array 処理結果（成功か失敗か、メッセージなど）
     */
    public function purchaseProduct($product_id) {
        // 1. データベースから商品情報を引っ張ってくる
        $product = Product::find($product_id);

        // ❌ そもそもそんな商品が存在しない場合
        if (!$product) {
            return [
                'success' => false,
                'message' => '指定された商品が見つかりません。',
                'status' => 404
            ];
        }

        // ❌ カリキュラムの条件③：在庫が0個ならエラーを返して購入させない！
        if ($product->stock <= 0) {
            return [
                'success' => false,
                'message' => '在庫がないため購入できません。',
                'status' => 400
            ];
        }

        // ⭕️ 在庫があれば購入処理スタート！
        // カリキュラムの条件①：sales テーブルにレコードを追加する
        $this->product_id = $product_id;
        $this->save();

        // カリキュラムの条件②：products テーブルの在庫数を「マイナス1個」減算する
        $product->stock = $product->stock - 1;
        $product->save();

        // 画面（自販機）に「大成功したよ！」とお返事を返す準備
        return [
            'success' => true,
            'message' => '購入が完了しました。',
            'status' => 200
        ];
    }
}