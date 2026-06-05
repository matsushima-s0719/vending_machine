<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 初期画面
Route::get('/', function () {
    return view('welcome');
});

// ==========================================
// 認証機能（手作りのドアに一本化してスッキリ！✨）
// ==========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// ✨ ヘッダーの「Logout」ボタンを押した時に、松島さんのコントローラーに走るように設定！
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// 自動販売機・商品管理システム（🔒 ログイン認証付きグループ）
// ==========================================
Route::middleware(['auth'])->group(function () {

    // 一覧表示
    Route::get('/vending_machine', [ProductController::class, 'index'])->name('product.index');

    // 新規登録
    Route::get('/product_register', [ProductController::class, 'showRegister'])->name('product.register');
    Route::post('/product_register', [ProductController::class, 'register'])->name('product.store');

    // 詳細表示
    Route::get('/product_detail/{id}', [ProductController::class, 'showDetail'])->name('product.detail');

    // 編集・更新
    Route::get('/product_edit/{id}', [ProductController::class, 'showEdit'])->name('product.edit');
    Route::post('/product_update/{id}', [ProductController::class, 'update'])->name('product.update');

    // 削除
    Route::delete('/product_destroy/{id}', [ProductController::class, 'destroy'])->name('product.destroy');

});