<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DbController extends Controller
{
    public function showRegister()
    {
        return view('register');
    }

    // 登録ボタンを押したときの処理
    public function register(Request $request)
    {
        // 1. 入力値を受け取る
        $name = $request->input('name');
        $pass = $request->input('pass');
        $passConfirm = $request->input('pass_confirm');

        // 2. パスワードが一致するかチェック
        if ($pass !== $passConfirm) {
            return redirect('/register')
                ->withInput()  // 入力したユーザー名を保持
                ->with('error', 'パスワードが一致しません。もう一度入力してください。');
        }

        // 3. 同じユーザー名が既に登録されていないかチェック
        $exists = DB::table('syains')->where('name', $name)->exists();
        if ($exists) {
            return redirect('/register')
                ->withInput()
                ->with('error', 'そのユーザー名は既に使用されています。');
        }

        // 4. syainsテーブルにINSERT
        DB::table('syains')->insert([
            'name' => $name,
            'pass' => $pass,
            'role' => 1,              // デフォルト値
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 5. 登録完了 → ログイン画面へ
        return redirect('/login')->with('success', '登録が完了しました。ログインしてください。');
    }

    // 経理メニュー画面を表示
    public function keiriMenu(Request $request)
    {
    //経理部(role=2)以外は弾く
        if ($request->session()->get('user_role') != 2) {
            return redirect('/home')->with('error', 'この操作の権限がありません');
    }
        return view('keiri');
    }

    // レビュー編集確認画面を表示
    public function showEdit($id)
    {
    $review = DB::table('reviews')->where('id', $id)->first();
    return view('edit', compact('review'));
    }

    public function showReview()
    {
    $book_list = DB::table('syosekis')->get();
    return view('review', compact('book_list'));
    }

    public function showSyosekiReview($id)
    {
    $syoseki = DB::table('syosekis')->where('id', $id)->first();
    $reviews = DB::table('reviews')->where('syoseki_id', $id)->get();
    return view('syoseki_review', compact('syoseki', 'reviews'));
    }

}
