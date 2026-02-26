<?php

use App\Http\Controllers\ApparelUserController;
use App\Http\Controllers\ApparelProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FavoriteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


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

// 管理画面
Route::group(['prefix' => '/admin', 'as' => 'admin.'], function(){
  // 管理画面トップ
  Route::get('/', 'admin\AdminController@index')->name('index');
  // 商品登録画面
  Route::get('/product/add', 'admin\ProductController@add')->name('product.add');
});


//ログイン画面
Route::get('/login', [LoginController::class, 'login'])->name('login.form');
//ログイン処理
Route::post('/login', [LoginController::class, 'authenticator'])->name('login.authenticator');
//ログアウト
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

//登録画面
Route::get('/register', [RegisterController::class, 'register'])->name('register');
//登録画面に戻る
Route::get('/register/back', [RegisterController::class, 'back'])->name('register.back');
//確認画面
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');
//完了画面
Route::post('/register/complete', [RegisterController::class, 'complete'])->name('register.complete');

//メール認証
//認証案内
Route::get('/email/verify', function() {
  return view('verify-email');
})->middleware('auth')->name('verification.notice');
//認証完了
Route::get('/email/verify/{id}/{hash}', function(EmailVerificationRequest $request){
  $request->fulfill();
  Auth::logout();
  return redirect()->route('login.form');
})->middleware(['auth','signed'])->name('verification.verify');
//再送
Route::post('/email/verification-notification', function(){
  request()->user()->sendEmailVerificationNotification();
  return back();
})->middleware(['auth','throttle:6,1'])->name('verification.send');


//トップ画面(ユーザー画面)
Route::get('/', [ApparelProductController::class, 'index'])->name('apparel.index');

//カテゴリ
Route::get('/product/category/{category}', [CategoryController::class, 'category'])->name('category');

//お気に入り
Route::middleware('auth')->group(function(){
  Route::post('/favorite/{product}', [FavoriteController::class, 'add'])->name('favorites.add');
  Route::delete('/favorite/{product}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');
});

//商品詳細
Route::get('/product/{product}', [ApparelProductController::class, 'detail'])->name('detail');
//トップページに戻る
Route::get('/top/back', [ApparelProductController::class, 'topback'])->name('top.back');




