<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Models\User;

use Illuminate\Http\Request;

class UserController extends Controller
{
    // 入力画面を表示するメソッド
    public function create()
    {
        return view('register');
    }

    // フォーム送信時の処理・バリデーションを行うメソッド
    public function store(StoreUserRequest $request)
    {
        User::create($request->validated());

        // バリデーションルールの設定
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        // バリデーション通過後の処理 (完了画面へデータを渡すなど)
        return view('register_success');
    }
}
