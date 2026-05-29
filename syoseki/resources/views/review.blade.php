<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>書籍一覧</title>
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

        
        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            width: 100%;
            max-width: 1000px; 
        }

        .book-link {
            text-decoration: none;
            color: inherit;
            display: block;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .book-link:hover {
            transform: translateY(-5px);
        }

        .book-preview-card { 
            background: white; 
            border: 1px solid #ddd; 
            border-radius: 8px; 
            padding: 20px; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            height: 100%;
            box-sizing: border-box;
        }

        .book-preview-card:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        
        .book-image { 
            width: 100%; 
            height: auto; 
            min-height: 360px; 
            background-color: #eee; 
            object-fit: contain; 
            border-radius: 4px; 
        }
        
        
        .book-title { 
            font-weight: bold; 
            font-size: 18px; 
            margin: 15px 0 5px 0; 
            color: #111; 
        }
        .book-author { 
            font-size: 15px; 
            color: #666; 
            margin-bottom: 12px; 
        }
        .book-isbn { 
            font-size: 13px; 
            color: #999; 
        }
        
    </style>
</head>
<body>

    <h1>📚 書籍一覧</h1>
    <div class="search-form-box" style="background: white; border: 1px solid #ddd; border-radius: 8px; padding: 20px; margin-bottom: 25px; width: 100%; max-width: 1000px; box-sizing: border-box; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
        <form action="/syoseki/top" method="get" style="display: flex; flex-wrap: wrap; gap: 15px; align-items: flex-end;">
            
            <div style="width: 250px; display: flex; flex-direction: column;">
                <label style="font-weight: bold; font-size: 13px; margin-bottom: 6px; color: #333;">キーワード検索</label>
                <input type="text" name="search_keyword" value="{{ request('search_keyword') }}" style="width: 100%; border: 1px solid #ddd; border-radius: 6px; padding: 8px; font-size: 14px; box-sizing: border-box; height: 38px;" placeholder="書籍名、著者、ISBNを入力">
            </div>
            <div style="width: 200px; display: flex; flex-direction: column;">
                <label style="font-weight: bold; font-size: 13px; margin-bottom: 6px; color: #333;">ジャンル</label>
                <select name="search_genre" style="width: 100%; border: 1px solid #ddd; border-radius: 6px; padding: 8px; font-size: 14px; box-sizing: border-box; height: 38px; cursor: pointer; background: white;">
                    <option value="">すべてのジャンル</option>
                    <option value="推理、ミステリー" {{ request('search_genre') == '推理、ミステリー' ? 'selected' : '' }}>推理、ミステリー</option>
                    <option value="ファンタジー" {{ request('search_genre') == 'ファンタジー' ? 'selected' : '' }}>ファンタジー</option>
                    <option value="SF" {{ request('search_genre') == 'SF' ? 'selected' : '' }}>SF</option>
                    <option value="歴史、時代小説" {{ request('search_genre') == '歴史、時代小説' ? 'selected' : '' }}>歴史、時代小説</option>
                    <option value="エッセイ、ノンフィクション" {{ request('search_genre') == 'エッセイ、ノンフィクション' ? 'selected' : '' }}>エッセイ、ノンフィクション</option>
                    <option value="ビジネス" {{ request('search_genre') == 'ビジネス' ? 'selected' : '' }}>ビジネス</option>
                    <option value="実用書" {{ request('search_genre') == '実用書' ? 'selected' : '' }}>実用書</option>
                    <option value="専門書" {{ request('search_genre') == '専門書' ? 'selected' : '' }}>専門書</option>
                    <option value="ライトノベル" {{ request('search_genre') == 'ライトノベル' ? 'selected' : '' }}>ライトノベル</option>
                    <option value="コミック" {{ request('search_genre') == 'コミック' ? 'selected' : '' }}>コミック</option>
                </select>
            </div>
            <!-- 検索・クリアボタン -->
            <div style="display: flex; gap: 8px;">
                <button type="submit" style="background: #333; color: white; border: none; padding: 0 25px; border-radius: 6px; font-size: 14px; font-weight: bold; cursor: pointer; height: 38px; transition: background 0.2s ease;">検索</button>
                @if(request()->filled('search_keyword') || request()->filled('search_genre'))
                    <a href="/syoseki/top" style="display: flex; align-items: center; justify-content: center; background: #ccc; color: #333; text-decoration: none; padding: 0 15px; border-radius: 6px; font-size: 14px; font-weight: bold; cursor: pointer; height: 38px; box-sizing: border-box; border: 1px solid #bbb;">クリア</a>
                @endif
            </div>
        </form>
    </div>
    <div class="book-grid">
        @foreach($book_list as $book)
            <a href="{{ route('syoseki.review', $book->id) }}" class="book-link">
                <div class="book-preview-card">
                    @if(!empty($book->isbn))
                        <img src="{{ asset('images/' . $book->isbn . '.png') }}" alt="{{ $book->title }}" class="book-image">
                    @else
                        <!-- 【修正】No Image表示の高さも画像に合わせるためCSSクラスを適用 -->
                        <div class="book-image" style="display: flex; align-items: center; justify-content: center; color: #aaa; font-size: 16px;">No Image</div>
                    @endif

                    <div class="book-title">{{ $book->title }}</div>
                    <div class="book-author">{{ $book->author ?? '著者不明' }}</div>
                    <div class="book-isbn">ISBN: {{ $book->isbn }}</div>
                </div>
            </a>
        @endforeach
    </div>

</body>
</html>