<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\LogRequestMiddleware; // 💡 ❶ ここにミドルウェアのインポートを追加！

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

Route::get('/', function () {
    return redirect('/users');
});

Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/users/create', [UserController::class, 'create'])->name('users.create');


// 💡 ❷ 末尾に「->middleware(LogRequestMiddleware::class)」をドットではなく「->」で繋げます！
Route::post('/users', [UserController::class, 'store'])->name('users.store')->middleware(LogRequestMiddleware::class);