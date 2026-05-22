<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    use HasFactory;

    /**
     * 商品一覧を取得（検索キーワードがあれば絞り込み）
     */
    public function getList($keyword_name = null, $keyword_company = null) {
        $query = DB::table('products')
            ->join('companies', 'products.company_id', '=', 'companies.id')
            ->select('products.*', 'companies.company_name as company_name');

        if ($keyword_name !== null) {
            // ⭕️ products.name から products.product_name に修正しました！
            $query->where('products.product_name', 'LIKE', "%{$keyword_name}%");
        }

        if ($keyword_company !== null) {
            $query->where('products.company_id', $keyword_company);
        }

        return $query->orderBy('products.id', 'asc')->get();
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