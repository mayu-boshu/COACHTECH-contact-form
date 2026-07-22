<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|confirmed|min:8',
        ], [

            // a. お名前が未入力
            'name.required' => 'お名前を入力してください',

            // b. メールアドレスが未入力
            'email.required' => 'メールアドレスを入力してください',

            // c. メール形式ではない
            'email.email' => 'メールアドレスはメール形式で入力してください',

            // d. パスワードが未入力
            'password.required' => 'パスワードを入力してください',

            // e. パスワードが8文字未満
            'password.min' => 'パスワードは8文字以上で入力してください',

            // f. 確認用パスワードが一致しない
            'password.confirmed' => 'パスワードと一致しません',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect('/admin');
    }
}

