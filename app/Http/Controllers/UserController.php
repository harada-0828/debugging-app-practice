<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Log; // ❷ 👈 必ずこのエリア（namespaceの下）に書いてください！



class UserController extends Controller
{
    public function index()
    {
        $users = User::all();

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {

// 💡 ここに dd() を設置して、送られてきたデータの中身を確認する！
    //dd($request->all());

    // 1. メールアドレスの重複をチェックするバリデーションを追加
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users,email', // ここが重要
        'password' => 'required|string|min:8',
    ]
    , [
        // ★ ここにカスタムメッセージを追加します
        'email.unique' => 'このメールアドレスは既に登録されています。',
    ]);
    


    // 2. バリデーションを通過した場合のみ、データベースに保存される
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
    ]);


        return redirect('/users');
    }
}
