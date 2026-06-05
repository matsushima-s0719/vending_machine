<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth; // 🌟 ログイン機能に必須

// classの開きカッコ { は改行する
class AuthController extends Controller
{
    // functionの開きカッコ { は改行せず、前にスペースを記述
    public function showLogin() {
        return view('auth.login');
    }

    public function showRegister() {
        return view('auth.register');
    }

    public function register(Request $request) {
        // バリデーション（入力チェック）
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // 規約2に従い、ModelのDB操作メソッドを呼び出す
        $userModel = new User();
        $userModel->createUser($request->name, $request->email, $request->password);

        // 登録完了後、ログイン画面へ移動させる
        return redirect()->route('login');
    }

    public function login(Request $request) {
        // 入力されたデータのチェック
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // Auth::attempt でメールアドレスとパスワードが一致するか自動チェック！
        if (Auth::attempt($credentials)) {
            // セッション（ログイン状態）を新しく作り直す（セキュリティ対策）
            $request->session()->regenerate();

            // ログイン成功したら、昨日作った「商品一覧画面」へ移動させる！
            return redirect('/vending_machine');
        }

        // もしパスワードが間違っていたら、エラーを持たせて元の画面に戻す
        return back()->withErrors([
            'email' => 'メールアドレスまたはパスワードが間違っています。',
        ]);
    }

    /**
     * ✨ 新しく追加：ログアウト処理
     */
    public function logout(Request $request) {
        Auth::logout(); // 🌟 ログイン状態を解除！

        $request->session()->invalidate(); // セッションを壊す（安全のため）
        $request->session()->regenerateToken(); // CSRFトークンを新しく作り直す（安全のため）

        return redirect('/login'); // ログアウトしたらログイン画面へ強制送還！
    }
}