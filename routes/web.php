<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthenticatedSessionController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\LoginController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//ーーーお問い合わせーーー
//お問い合わせ入力画面を表示
Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');

//お問い合わせ送信
Route::post('/contacts', [ContactController::class, 'store'])->name('contacts.store');

//お問い合わせ確認画面
Route::post('/contacts/confirm', [ContactController::class, 'confirm'])->name('contacts.confirm');

//保存？？
Route::post('/contacts', [ContactController::class, 'store']);

//お問い合わせ完了画面
Route::get('/contacts/thanks', function () {
    return view('contacts.thanks');
})->name('contacts.thanks');

//ーーー管理者画面ーーー
// 登録画面
Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

//ログイン
Route::get('/login', [LoginController::class, 'create'])->name('login');

Route::post('/login', [LoginController::class, 'login']);

//ログアウト
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// 管理者画面
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index']);

    Route::middleware(['auth'])->group(function () {
        // 管理画面メイン（一覧・検索）
        Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');

        //エクスポート
        Route::get('/admin/export', [AdminController::class, 'export'])->name('admin.export');

        //お問い合わせの詳細取得
        Route::get('/admin/contacts/{id}', [AdminController::class, 'show'])->name('admin.show');

        //お問い合わせ削除処理
        Route::delete('/admin/contacts/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');

        //タグ追加
        Route::post('/admin/tags', [TagController::class, 'store'])->name('tags.store');

        Route::get('/admin/tags/{tag}/edit', [TagController::class, 'edit'])->name('tags.edit');

        //タグ編集/更新
        Route::put('/admin/tags/{id}', [TagController::class, 'update'])->name('tags.update');

        //タグ削除
        Route::delete('/admin/tags/{id}', [TagController::class, 'destroy'])->name('tags.destroy');
    });


});

