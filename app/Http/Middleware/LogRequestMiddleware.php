<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // 💡 ログを使うためのインポート
use Symfony\Component\HttpFoundation\Response;

class LogRequestMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // 🐾 【前処理】コントローラーにデータが届く前にログを記録する！
        Log::info('--- [Middleware] リクエスト受信 ---', $request->all());

        // 次の処理（コントローラー）へリクエストをパスする
        return $next($request);
    }
}