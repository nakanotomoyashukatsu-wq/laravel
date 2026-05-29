<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $book->title }} のレビュー登録</title>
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

        h1 { 
            color: #333; 
            margin: 0 0 20px 0;
        }

        .review-container {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            gap: 30px;
            width: 100%;
            max-width: 750px;
            margin-bottom: 20px;
        }

        @media (max-width: 600px) {
            .review-container {
                flex-direction: column;
                align-items: center;
                gap: 20px; 
            }
        }
        
        /* 左側の書籍カード */
        .book-preview-card { 
            background: white; 
            border: 1px solid #ddd; 
            border-radius: 8px; 
            padding: 15px; 
            width: 200px; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            align-self: flex-start;
        }

        .book-image { 
            width: 100%; 
            height: auto; 
            min-height: 250px; 
            background-color: #eee; 
            object-fit: contain; 
            border-radius: 4px; 
        }
        .book-title { 
            font-weight: bold; 
            font-size: 16px; 
            margin: 10px 0 5px 0; 
            color: #111; 
        }
        .book-author { 
            font-size: 14px; 
            color: #666; 
            margin-bottom: 10px; 
        }
        .book-isbn { 
            font-size: 12px; 
            color: #999; 
        }

        /* 右側の登録フォーム用カード */
        .form-card {
            flex: 1;
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            width: 100%;
            box-sizing: border-box;
        }

        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 8px;
            color: #333;
        }

        .rating-options {
            display: flex;
            gap: 15px;
        }
        .rating-options label {
            font-size: 15px;
            cursor: pointer;
        }

        .textarea-input {
            width: 100%;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 10px;
            font-size: 14px;
            font-family: sans-serif;
            resize: none;
            box-sizing: border-box;
        }
        .textarea-input:focus {
            outline: none;
            border-color: #aaa;
        }

        .submit-btn {
            display: block;
            margin: 0 auto;
            background: #333;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s ease;
        }
        .submit-btn:hover {
            background: #555;
        }

        .back-link {
            display: inline-block;
            margin-top: 10px;
            color: #0066cc;
            text-decoration: none;
            font-size: 16px;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <h1>📚 {{ isset($editingReview) ? 'レビュー編集' : 'レビュー新規登録' }}</h1>

    <!-- 💡 フォームの開始はここ1箇所だけに統一します -->
    {{-- 変更前 --}}
    {{-- <form action="{{ isset($editingReview) ? '/syoseki/reviewUpdate' : '/syoseki/reviewRegistration' }}" method="post" id="review-form"> --}}
    {{-- 変更後 --}}
    <form action="{{ isset($editingReview) ? '/syoseki/reviewConfirm' : '/syoseki/reviewRegistration' }}" method="post" id="review-form">
        @csrf
        <input type="hidden" name="syoseki_id" value="{{ $book->id }}">

        <!-- 💡 編集モードの時だけ、裏でレビューのIDも一緒に送信します -->
        @if(isset($editingReview))
            <input type="hidden" name="review_id" value="{{ $editingReview->id }}">
        @endif

        <div class="review-container">
            <!-- 対象書籍の簡易プレビュー -->
            <div class="book-preview-card">
                @if(!empty($book->isbn))
                    <img src="{{ asset('images/' . $book->isbn . '.png') }}" alt="{{ $book->title }}" class="book-image">
                @else
                    <div class="book-image" style="display: flex; align-items: center; justify-content: center; color: #aaa;">No Image</div>
                @endif

                <div class="book-title">{{ $book->title }}</div>
                <div class="book-author">{{ $book->author ?? '著者不明' }}</div>
                <div class="book-isbn">ISBN: {{ $book->isbn }}</div>
            </div>

            <!-- レビュー投稿用の入力フォーム -->
            <div class="form-card">
                <div class="form-group">
                    <span class="form-label">おすすめ度（1：悪い 〜 5：良い）</span>
                    <div class="rating-options">
                        @for($i = 1; $i <= 5; $i++)
                            <label>
                                <!-- 💡 過去データがある時は、そのおすすめ度を最初から選択（checked）状態にします -->
                                <input type="radio" name="rating" value="{{ $i }}" 
                                    {{ (isset($editingReview) && $editingReview->rating == $i) ? 'checked' : '' }} 
                                    required> {{ $i }}
                            </label>
                        @endfor
                    </div>
                </div>

                <div class="form-group">
                    <label for="comment" class="form-label">コメント</label>
                    <!-- 💡 過去データがある時は、そのコメントを最初から中身に表示（引用）します -->
                    <textarea id="comment" name="comment" class="textarea-input" rows="6" placeholder="レビュー内容を入力してください" required>{{ isset($editingReview) ? $editingReview->comment : '' }}</textarea>
                </div>

                <!-- ボタンエリア（横並びにして少し余白を持たせています） -->
                <div style="margin-top: 20px;">
                    <button type="submit" class="submit-btn" style="display: inline-block; margin: 0;">
                        {{ isset($editingReview) ? '変更を保存する' : 'レビューを登録する' }}
                    </button>

                    @if(isset($editingReview))
                        <button type="button" class="btn btn-delete" onclick="submitAsDelete()" style="margin-left: 10px;">
                            このレビューを削除する
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </form> <!-- 💡 正しい位置でフォームを閉じます -->

    <!-- キャンセルして元の詳細（過去レビュー一覧）画面に戻るためのリンク -->
    <a href="{{ route('syoseki.review', $book->id) }}" class="back-link">← レビュー閲覧画面に戻る</a>

    <!-- 💡 重複していたボディの閉じタグをきれいに整理しました -->
    <script>
        function submitAsDelete() {
            if (confirm('本当にこのレビューを削除しますか？')) {
                const form = document.getElementById('review-form');
                form.action = '/syoseki/reviewDelete'; // 送信先を削除に切り替え
                form.submit(); // 送信
            }
        }
    </script>
</body>
</html>