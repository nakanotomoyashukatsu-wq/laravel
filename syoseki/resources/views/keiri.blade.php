<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>経理メニュー</title>
    <style>
        body {
            background-color: #f7f9fa;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .menu-card {
            width: 100%;
            max-width: 450px;
            background-color: #ffffff;
            border: 1px solid #eff3f4;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            padding: 30px;
            box-sizing: border-box;
        }

        .menu-header {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            color: #0f1419;
            margin-bottom: 8px;
        }

        .menu-subtitle {
            text-align: center;
            color: #536471;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .menu-section {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .menu-btn {
            display: block;
            text-align: center;
            text-decoration: none;
            padding: 16px;
            border-radius: 12px;
            font-weight: bold;
            font-size: 16px;
            transition: all 0.2s;
        }

        /* 新規登録（青系・前向きな操作） */
        .menu-btn.create {
            background-color: #1d9bf0;
            color: #ffffff;
        }
        .menu-btn.create:hover {
            background-color: #1a8cd8;
        }

        /* 削除（赤系・注意が必要な操作） */
        .menu-btn.delete {
            background-color: #ffffff;
            color: #f4212e;
            border: 1px solid #f4212e;
        }
        .menu-btn.delete:hover {
            background-color: #fdecee;
        }

        /* 戻る（グレー系） */
        .menu-btn.back {
            background-color: #ffffff;
            color: #536471;
            border: 1px solid #eff3f4;
            margin-top: 18px;
        }
        .menu-btn.back:hover {
            background-color: #f7f9fa;
        }

        .btn-desc {
            display: block;
            font-size: 12px;
            font-weight: normal;
            margin-top: 4px;
            opacity: 0.85;
        }
    </style>
</head>

<body>
    <div class="menu-card">
        <div class="menu-header">📚 経理メニュー</div>
        <div class="menu-subtitle">書籍の管理操作を選んでください</div>

        <div class="menu-section">
            <a href="/books/create" class="menu-btn create">
                書籍の新規登録
                <span class="btn-desc">新しい書籍をデータベースに追加します</span>
            </a>

            <a href="/books/delete" class="menu-btn delete">
                書籍の削除
                <span class="btn-desc">既存の書籍をデータベースから削除します</span>
            </a>

            <a href="/home" class="menu-btn back">ホームに戻る</a>
        </div>
    </div>
</body>
</html>