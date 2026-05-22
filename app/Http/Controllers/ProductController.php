<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage; // ✨ 古い画像を消すための道具を追加！

class ProductController extends Controller
{
    // ✨ クラス全体でProductモデルを使い回すための変数を準備
    protected $product_model;

    // ✨ コンストラクタ：クラスが起動した瞬間にProductモデルをガチッとセット（重複を減らす！）
    public function __construct(Product $product) {
        $this->product_model = $product;
    }

    /**
     * 商品一覧表示
     */
    public function index(Request $request) {
        $keyword_name = $request->input('search_name');
        $keyword_company = $request->input('search_company');

        // ✨ 毎回newせず、セットしておいたモデルを使います
        $products = $this->product_model->getList($keyword_name, $keyword_company);

        // プルダウン用のメーカー一覧を取得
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
    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0', // ✨ min:0 でマイナス価格をガード！
            'stock' => 'required|integer|min:0', // ✨ min:0 でマイナス在庫をガード！
            'company_id' => 'required|integer',
            'comment' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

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

        // ✨ 存在しないデータへの備え：データがなければ404エラー画面を出す！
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

        // ✨ 存在しないデータへの備え：ここでもデータがなければ404！
        if (!$product) {
            abort(404);
        }

        $companies = DB::table('companies')->get();

        return view('product_edit', compact('product', 'companies'));
    }

    /**
     * 更新処理
     */
    public function update(Request $request, $id) {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0', // ✨ マイナス防止！
            'stock' => 'required|integer|min:0', // ✨ マイナス防止！
            'company_id' => 'required|integer',
            'comment' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $current_product = $this->product_model->getDetail($id);
        
        if (!$current_product) {
            abort(404);
        }

        $image_path = $current_product->img_path; 

        // 新しい画像がアップロードされた場合
        if ($request->hasFile('image')) {
            // ✨ 実务的な点：古い画像がすでに登録されていれば、サーバーから削除してゴミをなくす！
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
     * 削除処理
     */
    public function destroy($id) {
        // ✨ 商品を削除する前に、その商品が持っていた画像ファイルも綺麗にサーバーから消す！
        $product = $this->product_model->getDetail($id);
        if ($product && $product->img_path) {
            Storage::disk('public')->delete($product->img_path);
        }

        $this->product_model->deleteProduct($id);

        return redirect()->route('product.index');
    }
}