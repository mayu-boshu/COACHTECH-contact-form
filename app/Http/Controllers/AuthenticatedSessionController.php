<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    public function store(Request $request)
    {
        //入力値のバリデーション
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        //ログイン認証の実行
        if (Auth::attempt($credentials)) {
            // セッションIDを再生成（セキュリティ対策）
            $request->session()->regenerate();

            // 管理画面（/admin）へリダイレクト
            return redirect()->intended('/admin');
        }

        //認証失敗時：エラーメッセージを返してログイン画面に戻る
        return back()->withErrors([
            'email' => 'メールアドレスまたはパスワードが正しくありません。',
        ])->onlyInput('email');
    }

    /**
     * ログアウト処理（POST /logout）
     */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
