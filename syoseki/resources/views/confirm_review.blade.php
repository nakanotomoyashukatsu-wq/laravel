<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>レビュー変更確認</title>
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
        .book-title { font-weight: bold; font-size: 16px; margin: 10px 0 5px 0; color: #111; }
        .book-author { font-size: 14px; color: #666; margin-bottom: 10px; }
        .book-isbn { font-size: 12px; color: #999; }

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
        .form-group { margin-bottom: 20px; }
        .form-label {
            display: block;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 8px;
            color: #333;
        }

        /* 表示専用（編集不可）エリア */
        .display-box {
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 10px;
            font-size: 14px;
            color: #333;
        }

        .submit-btn {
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
        .submit-btn:hover { background: #555; }

        .cancel-btn {
            background: #ccc;
            color: #333;
            border: none;
            padding: 12px 30px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.2s ease;
            display: inline-block;
        }
        .cancel-btn:hover { background: #bbb; }
    </style>
</head>
<body>
    <h1>📚 レビュー変更確認</h1>

    <div class="review-container">
        <!-- 左：書籍プレビュー -->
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

        <!-- 右：確認エリア（表示のみ） -->
        <div class="form-card">
            <div class="form-group">
                <span class="form-label">おすすめ度（1：悪い 〜 5：良い）</span>
                <div class="display-box">{{ $rating }} / 5</div>
            </div>

            <div class="form-group">
                <span class="form-label">コメント</span>
                <div class="display-box" style="white-space: pre-wrap; min-height: 120px;">{{ $comment }}</div>
            </div>

            <div style="display: flex; gap: 15px; margin-top: 20px;">
                <!-- 変更する：DB更新を実行して書籍レビュー閲覧へ -->
                <form action="/syoseki/reviewUpdate" method="post">
                    @csrf
                    <input type="hidden" name="review_id" value="{{ $review_id }}">
                    <input type="hidden" name="syoseki_id" value="{{ $book->id }}">
                    <input type="hidden" name="rating" value="{{ $rating }}">
                    <input type="hidden" name="comment" value="{{ $comment }}">
                    <button type="submit" class="submit-btn">変更する</button>
                </form>

                <!-- キャンセル：編集画面に戻る -->
                <a href="{{ route('syoseki.review', $book->id) }}?cancel=1" class="cancel-btn">キャンセル</a>
            </div>
        </div>
    </div>
</body>
</html>