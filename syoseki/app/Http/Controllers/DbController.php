<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Syoseki;
use App\Models\Review;

class DbController extends Controller
{
    public function usercheck(Request $req)
    {
        $name = $req->input('name');
        $pass = $req->input('pass');

        $user = DB::table('syains')
                    ->where('name', $name)
                    ->where('pass', $pass)
                    ->first();

        if ($user !== null) {
            $req->session()->put('syain_id', $user->id);
            $req->session()->put('login_name', $user->name);

            return redirect('/syosekis/top');
        }
        return back()->withErrors([
            'login_error' => '氏名またはパスワードが違います。',
        ])->onlyInput('name');
    }

    public function index(Request $req)
    {
        $query = Syoseki::query();

        // 💡 【条件①】キーワードが入力されている場合（書籍名・著者・ISBNを横断）
        if ($req->filled('search_keyword')) {
            $keyword = $req->search_keyword;
            
            $query->where(function($q) use ($keyword) {
                $q->where('title', 'like', '%' . $keyword . '%')
                ->orWhere('author', 'like', '%' . $keyword . '%')
                ->orWhere('isbn', 'like', '%' . $keyword . '%');
            });
        }

        // 💡 【条件②】ジャンルが選択されている場合（完全一致で絞り込み）
        // ※データベースの書籍テーブルに「genre」という列名（カラム）がある前提のコードです
        if ($req->filled('search_genre')) {
            $query->where('genre', $req->search_genre);
        }

        // 検索条件を適用した全書籍リストを取得
        $book_list = $query->get();

        return view('review', compact('book_list'));
    }
    // 特定の書籍のレビュー詳細画面を表示
    public function review(Request $req, $id)
    {
        // 1. まずは指定された本を1件取得
        $book = Syoseki::findOrFail($id);

        // 2. この本に紐づくレビューのクエリ（命令の準備）を作成
        $query = Review::where('syoseki_id', $id);

        // 💡 【条件①】社員IDが入力されている場合
        if ($req->filled('search_syain')) {
            $query->where('syain_id', 'like', '%' . $req->search_syain . '%');
        }

        // 💡 【条件②】おすすめ度が選択されている場合
        if ($req->filled('search_rating')) {
            $query->where('rating', $req->search_rating);
        }

        // 💡 【条件③】コメント内容（キーワード）が入力されている場合
        if ($req->filled('search_comment')) {
            $query->where('comment', 'like', '%' . $req->search_comment . '%');
        }

        // 3. 絞り込んだ結果のレビュー一覧を取得し、本のデータにセットする
        $book->setRelation('reviews', $query->get());

        return view('detail', compact('book'));
    }
    public function reviewRegistration(Request $req)
    {
        // レビューモデルを新しく作成
        $reviews = new Review();

        // フォームから送信されたデータをデータベースの列に代入
        $reviews->comment = $req->comment;
        $reviews->rating = $req->rating;
        $reviews->syoseki_id = $req->syoseki_id;
        
        // セッションからログイン中の社員IDを取得（なければ0）
        $reviews->syain_id = $req->session()->get('syain_id', 0);

        // データベースに保存
        $reviews->save();

        // 登録が終わったら、その本のレビュー詳細画面へ戻す（遷移をスムーズにするため）
        return redirect()->route('syoseki.review', $req->syoseki_id);
    }
    public function reviewUpdate(Request $req)
    {
        $review = Review::findOrFail($req->review_id);

        if ($review->syain_id == $req->session()->get('syain_id')) {
            $review->comment = $req->comment;
            $review->rating = $req->rating;
            $review->save(); // データベースを通常更新
        }

        return redirect()->route('syoseki.review', $req->syoseki_id);
    }

    // ⭕ レビューの削除処理（復活）
    public function reviewDelete(Request $req)
    {
        // 削除対象のレビューを検索
        $review = Review::findOrFail($req->review_id);

        // 💡 削除する前に、このレビューが「どの書籍のものか」を裏で控えておきます（404対策）
        $syosekiId = $review->syoseki_id;

        // セキュリティチェック（本人の場合のみ削除）
        if ($review->syain_id == $req->session()->get('syain_id')) {
            $review->delete(); // データベースから削除
        }

        // 💡 控えておいた書籍IDを使って、確実に元の詳細画面へ戻します
        return redirect()->route('syoseki.review', $syosekiId);
    }
    public function reviewCreate(Request $req, $id)
    {
        // どの本に対するレビューか分かるように書籍データを取得
        $book = Syoseki::findOrFail($id);

        // 💡 URLに「review_id」が含まれているかチェックして、過去データをロードします
        $editingReview = null;
        if ($req->has('review_id')) {
            // 編集対象の過去レビューをデータベースから取得
            $editingReview = Review::findOrFail($req->review_id);
        }

        // 画面に「book」と一緒に「editingReview（過去データ）」も渡して表示します
        return view('create_review', compact('book', 'editingReview'));
    }
    public function reviewConfirm(Request $request)
    {
    $book = DB::table('syosekis')->where('id', $request->syoseki_id)->first();

    return view('confirm_review', [
        'book'      => $book,
        'review_id' => $request->review_id,
        'rating'    => $request->rating,
        'comment'   => $request->comment,
    ]);
    }

} 
