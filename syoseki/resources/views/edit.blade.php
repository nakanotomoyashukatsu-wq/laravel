<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>おすすめ度の修正</title>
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
    </style>
</head>
<body>
    <h1>おすすめ度の修正</h1>
    
    <div style="background-color: #f5f5f5; padding: 15px; margin-bottom: 20px; max-width: 500px;">
        <p><strong>現在のコメント：</strong></p>
        <p style="white-space: pre-wrap; background: white; padding: 10px; border: 1px solid #ddd;">{{ $review->comment }}</p>
    </div>

    <form action="/review/update/{{ $review->id }}" method="post">
        @csrf
        @method('PUT')

        <input type="hidden" name="comment" value="{{ $review->comment }}">
        <input type="hidden" name="syoseki_id" value="{{ $review->syoseki_id }}">
        <input type="hidden" name="syain_id" value="{{ $review->syain_id }}">

        <h3>おすすめ度の再評価</h3>
        <p>おすすめ度（1：悪い 〜 5：良い）：</p>
        <div style="font-size: 1.2em; margin-bottom: 20px;">
            <label><input type="radio" name="rating" value="1" {{ $review->rating == 1 ? 'checked' : '' }} required> 1</label>
            <label><input type="radio" name="rating" value="2" {{ $review->rating == 2 ? 'checked' : '' }}> 2</label>
            <label><input type="radio" name="rating" value="3" {{ $review->rating == 3 ? 'checked' : '' }}> 3</label>
            <label><input type="radio" name="rating" value="4" {{ $review->rating == 4 ? 'checked' : '' }}> 4</label>
            <label><input type="radio" name="rating" value="5" {{ $review->rating == 5 ? 'checked' : '' }}> 5</label>
        </div>

        <input type="submit" value="おすすめ度を更新する">
    </form>
</body>
</html>