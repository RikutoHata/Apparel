<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;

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
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

//登録画面
Route::get('/register', [RegisterController::class, 'register'])->name('register');
//確認画面
Route::post('/register/confirm', [RegisterController::class, 'confirm'])->name('register.confirm');

//トップ画面(ユーザー画面)
Route::post('/', [UserController::class, 'user'])->name('top');

