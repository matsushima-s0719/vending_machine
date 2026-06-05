<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; 
use App\Http\Requests\ProductRequest; // ✨ 外注さん（フォームリクエスト）を呼び出し！

class ProductController extends Controller
{
    protected $product_model;

    public function __construct(Product $product) {
        $this->product_model = $product;
    }

    /**
     * 商品一覧表示（非同期検索・範囲検索対応版）
     */
    public function index(Request $request) {
        $keyword_name = $request->input('search_name');
        $keyword_company = $request->input('search_company');
        $min_price = $request->input('min_price');
        $max_price = $request->input('max_price');
        $min_stock = $request->input('min_stock');
        $max_stock = $request->input('max_stock');

        $products = $this->product_model->getList(
            $keyword_name, 
            $keyword_company, 
            $min_price, 
            $max_price, 
            $min_stock, 
            $max_stock
        );

        $companies = DB::table('companies')->get();

        return view('vending_machine', compact('products', 'companies'));
    }

    /**
     * 新規登録画面表示
     */
    public function showRegister() {
        $companies = DB::table('companies')->get();
        return view('product_register', compact('companies'));
    }

    /**
     * 新規登録処理
     */
    public function register(ProductRequest $request) {
        
        $image_path = null;
        if ($request->hasFile('image')) {
            $image_path = $request->file('image')->store('products', 'public');
        }

        $this->product_model->createProduct(
            $request->name,
            $request->price,
            $request->stock,
            $request->company_id,
            $request->comment,
            $image_path
        );

        return redirect()->route('product.register')->with('success', '商品を登録しました');
    }

    /**
     * 詳細表示
     */
    public function showDetail($id) {
        $product = $this->product_model->getDetail($id);

        if (!$product) {
            abort(404);
        }

        return view('product_detail', compact('product'));
    }

    /**
     * 編集画面表示
     */
    public function showEdit($id) {
        $product = $this->product_model->getDetail($id);

        if (!$product) {
            abort(404);
        }

        $companies = DB::table('companies')->get();

        return view('product_edit', compact('product', 'companies'));
    }

    /**
     * 更新処理
     */
    public function update(ProductRequest $request, $id) {
        
        $current_product = $this->product_model->getDetail($id);
        
        if (!$current_product) {
            abort(404);
        }

        $image_path = $current_product->img_path; 

        if ($request->hasFile('image')) {
            if ($image_path) {
                Storage::disk('public')->delete($image_path);
            }
            $image_path = $request->file('image')->store('products', 'public');
        }

        $this->product_model->updateProduct(
            $id, 
            $request->name, 
            $request->price, 
            $request->stock, 
            $request->company_id, 
            $request->comment, 
            $image_path
        );

        return redirect()->route('product.edit', ['id' => $id])->with('success', '商品を更新しました');
    }

   /**
     * 商品削除（非同期通信・Ajax対応版）
     */
    public function destroy($id) {
        $product = $this->product_model->getDetail($id);
        
        if ($product && $product->img_path) {
            Storage::disk('public')->delete($product->img_path);
        }

        $this->product_model->deleteProduct($id);

        return response()->json(['success' => true]);
    }
}