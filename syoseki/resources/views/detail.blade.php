<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $book->title }} のレビュー</title>
    <style>
        body { 
            font-family: sans-serif; 
            margin: 0;
            background-color: #f5f5f5; 
            color: #333;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
            box-sizing: border-box;
        }

        h1 { color: #333; margin: 0 0 20px 0; }

        .main-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
            width: 100%;
            max-width: 800px;
        }

        /* 書籍情報エリア */
        .book-detail-card { 
            background: white; 
            border: 1px solid #ddd; 
            border-radius: 8px; 
            padding: 25px; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.1); 
            display: flex;
            gap: 30px;
            width: 100%;
            box-sizing: border-box;
        }
        .book-image { width: 150px; height: auto; min-height: 200px; background-color: #eee; object-fit: contain; border-radius: 4px; }
        .book-info { flex: 1; }
        .book-title { font-weight: bold; font-size: 22px; margin: 0 0 10px 0; color: #111; }
        .book-author { font-size: 16px; color: #666; margin-bottom: 10px; }
        .book-isbn { font-size: 14px; color: #999; }

        .new-form-area {
        flex: 1;
        border-left: 1px solid #eee;
        padding-left: 30px;
        }

        @media (max-width: 700px) {
        .book-detail-card { flex-direction: column; align-items: center; text-align: center; gap: 20px; }
        .book-info { width: 100%; }
        .new-form-area { width: 100%; border-left: none; padding-left: 0; border-top: 1px solid #eee; padding-top: 20px; text-align: left; }
        }

        /* レビュー一覧エリア */
        .history-card { width: 100%; background: white; border: 1px solid #ddd; border-radius: 8px; padding: 25px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); box-sizing: border-box; }
        .history-title { font-size: 18px; font-weight: bold; margin: 0 0 15px 0; border-bottom: 2px solid #f4f4f4; padding-bottom: 8px; }
        
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #eee; padding: 12px; text-align: left; vertical-align: top; }
        th { background-color: #fafafa; font-size: 14px; font-weight: bold; }
        td { font-size: 14px; }

        /* アクションボタンの装飾 */
        .action-container { display: flex; gap: 8px; margin-top: 8px; }
        .btn { padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; cursor: pointer; text-decoration: none; border: none; }
        .btn-edit { background: #333; color: white; }
        .btn-edit:hover { background: #555; }
        .btn-delete { background: #cc0000; color: white; }
        .btn-delete:hover { background: #ff3333; }
        .btn-cancel { background: #ccc; color: #333; }
        .btn-cancel:hover { background: #bbb; }

        /* 元の登録枠のデザインを引き継いだ編集フォームの装飾 */
        .edit-form-box { display: none; margin-top: 15px; background: #fafafa; border: 1px dashed #aaa; border-radius: 6px; padding: 15px; }
        .form-group { margin-bottom: 15px; }
        .form-label { display: block; font-weight: bold; font-size: 13px; margin-bottom: 6px; color: #333; }
        .rating-options { display: flex; gap: 12px; }
        .rating-options label { font-size: 14px; cursor: pointer; }
        .textarea-input { width: 100%; border: 1px solid #ddd; border-radius: 6px; padding: 8px; font-size: 13px; font-family: sans-serif; resize: none; box-sizing: border-box; }
        .textarea-input:focus { outline: none; border-color: #aaa; }
        .submit-btn { background: #333; color: white; border: none; padding: 8px 20px; border-radius: 4px; font-size: 13px; font-weight: bold; cursor: pointer; }
        .submit-btn:hover { background: #555; }

        .back-link { display: inline-block; margin-top: 10px; color: #0066cc; text-decoration: none; font-size: 16px; }
        .back-link:hover { text-decoration: underline; }
        

    .btn-add-review {
    display: inline-block;
    background-color: #333; 
    color: white;
    text-decoration: none; 
    padding: 14px 28px; 
    border-radius: 6px;
    font-size: 15px;
    font-weight: bold;
    text-align: center;
    transition: background 0.2s ease, transform 0.1s ease;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1); 
    cursor: pointer;
}

/* マウスを乗せた（ホバー）時のエフェクト */
.btn-add-review:hover {
    background-color: #555; 
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.15); 
}

/* ボタンをクリックした瞬間（アクティブ）のエフェクト */
.btn-add-review:active {
    transform: translateY(0); 
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    </style>
</head>
<body>

    <div class="main-container">
    <h1>📚 書籍レビュー閲覧</h1>
    @if (session('flash_message'))
    <div style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 12px; border-radius: 6px; width: 100%; max-width: 800px; box-sizing: border-box; margin-bottom: 20px; font-weight: bold; text-align: center;">
        {{ session('flash_message') }}
    </div>
    @endif
    @if(request('cancel') == 1)
    <div style="background-color: #fff3cd; color: #856404; border: 1px solid #ffc107; padding: 12px; border-radius: 6px; width: 100%; max-width: 800px; box-sizing: border-box; margin-bottom: 20px; font-weight: bold; text-align: center;">
        キャンセルしました
    </div>
    @endif
        <div class="book-detail-card">
    @if(!empty($book->isbn))
        <img src="{{ asset('images/' . $book->isbn . '.png') }}" alt="{{ $book->title }}" class="book-image">
    @else
        <div class="book-image" style="display: flex; align-items: center; justify-content: center; color: #aaa;">No Image</div>
    @endif
    
    <!-- 書籍のテキスト情報 -->
    <div class="book-info">
        <div class="book-title">{{ $book->title }}</div>
        <div class="book-author">{{ $book->author ?? '著者不明' }}</div>
        <!-- <div class="book-isbn">ISBN: {{ $book->isbn }}</div> -->
    </div>

    <!-- 💡 【変更】右側のフォームを無くし、レビュー追加画面へ遷移するボタンを配置 -->
    <div class="new-form-area" style="display: flex; align-items: center; justify-content: center;">
    <a href="{{ url('/syoseki/review/create/' . $book->id) }}" class="btn-add-review">
        この書籍のレビューを追加
    </a>
</div>
</div>

        <div class="history-card">
    <!-- 💡 【変更】タイトルの横に検索欄を開閉するボタンを追加 -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <h2 class="history-title" style="margin: 0;">この書籍への過去のレビュー</h2>
        <button type="button" onclick="toggleSearchForm()" style="padding: 6px 12px; font-size: 13px; cursor: pointer; border-radius: 4px; border: 1px solid #ccc; background: #fff;">
            🔍
        </button>
    </div>

    <!-- 💡 【変更】JavaScriptで制御するために id="searchFormBox" を追加。検索中なら最初からflexで表示 -->
    @php
        $isSearching = request()->hasAny(['search_syain', 'search_rating', 'search_comment']);
    @endphp
<div id="searchFormBox" class="search-form-box" style="background: #fafafa; display: {{ $isSearching ? 'flex' : 'none' }}; border: 1px solid #eee; border-radius: 6px; padding: 15px; margin-bottom: 20px;">
    <form action="{{ route('syoseki.review', $book->id) }}" method="get" style="display: flex; flex-wrap: wrap; gap: 15px; align-items: flex-end; width: 100%;">
        
        <!-- ① 社員IDで検索 -->
        <div style="flex: 1; min-width: 150px;">
            <label class="form-label" style="font-size: 12px; margin-bottom: 4px;">社員ID</label>
            <input type="text" name="search_syain" value="{{ request('search_syain') }}" class="textarea-input" style="height: 35px; padding: 6px; width: 100%; box-sizing: border-box;" placeholder="社員IDを入力">
        </div>

        <!-- ② おすすめ度で検索 -->
        <div style="width: 130px;">
            <label class="form-label" style="font-size: 12px; margin-bottom: 4px;">おすすめ度</label>
            <select name="search_rating" class="textarea-input" style="height: 35px; padding: 6px; cursor: pointer; width: 100%; box-sizing: border-box;">
                <option value="">すべて</option>
                @for($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" {{ request('search_rating') == $i ? 'selected' : '' }}>{{ $i }} / 5</option>
                @endfor
            </select>
        </div>

        <!-- ③ コメント内容で検索 -->
        <div style="flex: 2; min-width: 200px;">
            <label class="form-label" style="font-size: 12px; margin-bottom: 4px;">コメント内容</label>
            <input type="text" name="search_comment" value="{{ request('search_comment') }}" class="textarea-input" style="height: 35px; padding: 6px; width: 100%; box-sizing: border-box;" placeholder="キーワードを入力">
        </div>

        <!-- 検索・クリアボタン -->
        <div style="display: flex; gap: 8px;">
            <button type="submit" class="submit-btn" style="padding: 8px 20px; font-size: 13px; height: 35px;">検索</button>
            @if($isSearching)
                <a href="{{ route('syoseki.review', $book->id) }}" class="btn btn-cancel" style="padding: 8px 15px; font-size: 13px; border: 1px solid #ccc; line-height: 1.4; height: 35px; box-sizing: border-box; text-decoration: none; background: #fff; color: #333; display: flex; align-items: center;">クリア</a>
            @endif
        </div>
    </form>
</div>
    @if(count($book->reviews) > 0)
        <table>
            <thead>
                <tr>
                    <th style="width: 15%;">社員ID</th>
                    <th style="width: 70%;">コメント内容</th>
                    <th style="width: 15%;">おすすめ度</th>
                </tr>
            </thead>
            <tbody>
                @foreach($book->reviews as $review)
                    <tr>
                        <td>{{ $review->syain_id }}</td>
                        
                        <!-- 自分のレビューの場合だけ、別ページの編集画面へのリンクにする -->
                        @if(session('syain_id') == $review->syain_id) 
                            <td style="padding: 0;">
                                <a href="{{ url('/syoseki/review/create/' . $book->id . '?review_id=' . $review->id) }}" 
                                class="my-review-cell" 
                                style="display: block; padding: 12px; color: inherit; text-decoration: none; cursor: pointer;"
                                title="クリックして別ページで編集・削除">
                                    {{ $review->comment }}
                                </a>
                            </td>
                        @else
                            <!-- 他人のレビューはクリックできない通常のテキスト表示 -->
                            <td>{{ $review->comment }}</td>
                        @endif

                        <td>{{ $review->rating }} / 5</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p style="text-align: center; color: #666; font-size: 14px;">まだこの書籍へのレビューはありません。</p>
    @endif
</div>

        <a href="/syoseki/top" class="back-link">← 書籍一覧に戻る</a>
    </div>

    <script>
    // 💡 ボタンを押したときに検索欄の表示・非表示（flex）を切り替える
    function toggleSearchForm() {
        const searchForm = document.getElementById('searchFormBox');
        // Blade側で初期状態が空（インライン未指定扱い）になるのを防ぐため、計算されたCSSまたは現在の状態をチェック
        if (searchForm.style.display === 'none' || searchForm.style.display === '') {
            searchForm.style.display = 'flex';
        } else {
            searchForm.style.display = 'none';
        }
    }

    // コメント枠をクリックしたときにフォームを開き、元の文字を隠す
    function openEditForm(id) {
        document.getElementById('edit-form-' + id).style.display = 'block';
        document.getElementById('comment-text-' + id).style.display = 'none';
    }

    // キャンセルを押したときにフォームを閉じ、元の文字を再表示する
    function closeEditForm(id) {
        document.getElementById('edit-form-' + id).style.display = 'none';
        document.getElementById('comment-text-' + id).style.display = 'block';
    }

    // 💡 削除ボタンが押されたとき、フォームの送信先を削除用に変更して送信する処理
    function submitAsDelete(id) {
    if (confirm('本当にこのレビューを削除しますか？')) {
        const form = document.getElementById('form-' + id);
        
        // 💡 404エラー防止：削除を実行する前に、送信先を「本のID付きのURL」に強制指定します
        // これにより、コントローラー側で削除が終わった後にどの本に戻ればいいか100%判別できるようになります
        form.action = '/syoseki/reviewDelete'; 
        form.submit();
    }
}
    </script>
</body>
</html>