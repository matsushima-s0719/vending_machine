<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ✨ 新設：これから作る「SalesController」を読み込む！
use App\Http\Controllers\SalesController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// ==========================================
// 🥤 自動販売機：購入処理API
// ==========================================
// 外部（自動販売機）からPOST送信でリクエストが来たら、SalesControllerのpurchaseメソッドを動かす
Route::post('/purchase', [SalesController::class, 'purchase']);