<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// 初期画面
Route::get('/', function () {
    return view('welcome');
});

// Laravel標準の認証機能・ホーム画面
Auth::routes();
Route::get('/home', [HomeController::class, 'index'])->name('home');

// ==========================================
// 認証機能（独自追加分）
// ==========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// ==========================================
// 自動販売機・商品管理システム（🔒 ログイン認証付きグループに修正）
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
    Route::post('/product_destroy/{id}', [ProductController::class, 'destroy'])->name('product.destroy');

});