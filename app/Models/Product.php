<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    use HasFactory;

    /**
     * 商品一覧を取得する（検索条件付き・空文字安全版）
     */
    public function getList($keyword_name = null, $keyword_company = null, $min_price = null, $max_price = null, $min_stock = null, $max_stock = null) {
        $query = DB::table('products')
            ->join('companies', 'products.company_id', '=', 'companies.id')
            ->select('products.*', 'companies.company_name as company_name');

        // ① 商品名（空文字でなければ条件追加）
        if ($keyword_name !== null && $keyword_name !== '') {
            $query->where('products.product_name', 'LIKE', "%{$keyword_name}%");
        }

        // ② メーカー名
        if ($keyword_company !== null && $keyword_company !== '') {
            $query->where('products.company_id', $keyword_company);
        }

        // ✨ ③ 価格の下限（空文字対策入り！）
        if ($min_price !== null && $min_price !== '') {
            $query->where('products.price', '>=', $min_price);
        }

        // ✨ ④ 価格の上限（空文字対策入り！）
        if ($max_price !== null && $max_price !== '') {
            $query->where('products.price', '<=', $max_price);
        }

        // ✨ ⑤ 在庫数の下限（空文字対策入り！）
        if ($min_stock !== null && $min_stock !== '') {
            $query->where('products.stock', '>=', $min_stock);
        }

        // ✨ ⑥ 在庫数の上限（空文字対策入り！）
        if ($max_stock !== null && $max_stock !== '') {
            $query->where('products.stock', '<=', $max_stock);
        }

        return $query->orderBy('products.id', 'desc')->get();
    }

    /**
     * 商品を新規登録
     */
    public function createProduct($name, $price, $stock, $company_id, $comment = null, $image_path = null) {
        DB::table('products')->insert([
            'product_name' => $name, // ⭕️ product_name に修正しました！
            'price' => $price,
            'stock' => $stock,
            'company_id' => $company_id,
            'comment' => $comment,
            'img_path' => $image_path, // ⭕️ img_path に修正しました！
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * 商品の詳細情報を取得
     */
    public function getDetail($id) {
        return DB::table('products')
            ->join('companies', 'products.company_id', '=', 'companies.id')
            ->select('products.*', 'companies.company_name as company_name')
            ->where('products.id', $id)
            ->first();
    }

    /**
     * 商品情報を更新
     */
    public function updateProduct($id, $name, $price, $stock, $company_id, $comment = null, $image_path = null) {
        DB::table('products')->where('id', $id)->update([
            'product_name' => $name, // ⭕️ product_name に修正しました！
            'price' => $price,
            'stock' => $stock,
            'company_id' => $company_id,
            'comment' => $comment,
            'img_path' => $image_path, // ⭕️ img_path に修正しました！
            'updated_at' => now(),
        ]);
    }

    /**
     * 商品を削除
     */
    public function deleteProduct($id) {
        DB::table('products')
            ->where('id', $id)
            ->delete();
    }
}