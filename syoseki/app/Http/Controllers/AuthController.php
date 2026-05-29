<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ★ ログイン画面を表示する関数
    public function showLoginForm()
    {
        return view('index'); // index.blade.php を表示
    }

    // ★ ログイン処理を行う関数（クラスの中に配置します）
    public function login(Request $req)
    {
        $userName = $req->input('userName');
        $password = $req->input('pass');

        // 1. 入力された氏名に一致する社員をデータベースから取得
        $syain = DB::table('syains')->where('name', $userName)->first();

        // 2. 社員が見つかり、かつパスワードが正しいかチェック
        if ($syain && $password == $syain->pass) { 
            
            // 認証成功：セッションに情報を保存
            $req->session()->put('syain_id', $syain->id);
            $req->session()->put('syain_name', $syain->name);

            // 書籍レビュー画面へリダイレクト
            return redirect('/syoseki/top');
        }

        // 失敗時
        return back()->withErrors(['error' => '氏名またはパスワードが正しくありません']);
    }
}