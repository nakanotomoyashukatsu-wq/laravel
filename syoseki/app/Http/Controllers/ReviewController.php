<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class ReviewController extends Controller
{
    // レビュー画面（入力フォーム）を表示する
    public function index()
    {
        return view('review');
    }

    // データを保存する処理
    public function store(Request $req)
    {
        // 1. 書籍テーブルに保存し、自動連番された「書籍ID」を取得
        $syosekiId = DB::table('syosekis')->insertGetId([
            'isbn'       => $req->input('isbn'),
            'title'      => $req->input('title'),
            'author'     => 'なし', // 前回「なし」で固定化
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. セッションに保存するデータの塊を作る
        $newReview = [
            'syain_id'   => session('syain_id'),   // ログイン時のセッションから抽出
            'syoseki_id' => $syosekiId,            // 発行された書籍ID
            'isbn'       => $req->input('isbn'),
            'comment'    => $req->input('comment'),
            'rating'     => $req->input('rating'),
            'created_at' => now()->format('Y-m-d H:i'),
        ];

        // 3. セッションの配列にデータを追加
        $req->session()->push('all_reviews', $newReview);

        // 4. 書籍一覧ページへ移動
        return redirect()->route('books.index');
    }
}