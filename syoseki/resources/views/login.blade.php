<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン</title>
    <style>
        /* 1. 画面全体のベース（タイムラインや投稿画面と統一） */
body {
    background-color: #f7f9fa;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh; /* 画面の縦真ん中に配置 */
}

/* 2. 背景のオーバーレイ（全画面の薄いグレーにするため透明度を調整） */
.window-overlay {
    display: flex;
    width: 100%;
    justify-content: center;
    align-items: center;
}

/* 3. 認証カードの枠組み（タイムライン枠とサイズ・角丸を統一） */
.window-content.passInput {
    width: 100%;
    max-width: 450px; /* ログイン画面用に少しコンパクトに */
    background-color: #ffffff;
    border: 1px solid #eff3f4;
    border-radius: 16px; /* 今風の丸み */
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    overflow: hidden;
    padding: 30px;
    box-sizing: border-box;
}

/* 4. ヘッダーのデザイン（ロゴの代わりに鍵マークを配置） */
.window-header {
    text-align: center;
    font-size: 24px;
    font-weight: bold;
    color: #0f1419;
    margin-bottom: 25px;
}

/* 5. フォーム内のレイアウト（縦並び） */
.login-form {
    display: flex;
    flex-direction: column;
}

.form-group {
    display: flex;
    flex-direction: column;
    width: 100%;
}

/* 6. ラベル文字（Twitterブルーに統一） */
.form-group label {
    font-weight: bold;
    color: #1d9bf0;
    font-size: 14px;
    margin-bottom: 5px;
}

/* 7. 入力欄のデザイン（投稿画面のスタイルと完全統一） */
.form-group input[type="text"],
.form-group input[type="password"] {
    width: 100%;
    box-sizing: border-box;
    padding: 12px 16px;
    border: 1px solid #eff3f4;
    border-radius: 8px;
    background-color: #f7f9fa;
    font-size: 16px;
    color: #0f1419;
    outline: none;
    transition: all 0.2s;
}

/* 入力欄をクリックしたとき（Twitterブルーに光る） */
.form-group input:focus {
    border-color: #1d9bf0;
    background-color: #ffffff;
    box-shadow: 0 0 0 2px rgba(29, 155, 240, 0.1);
}

/* 8. エラーメッセージ（赤色でスッキリ表示） */
#error-message {
    color: #f4212e; /* Twitterの警告赤 */
    font-size: 14px;
    font-weight: bold;
    margin-bottom: 15px;
    text-align: center;
    min-height: 20px; /* メッセージが入った時にガタつかないように固定 */
}

/* 9. 送信するボタン（Twitterのログインボタン風のカプセル型） */
.btn {
    background-color: #0f1419; /* あえてここは引き締めるために黒（または#1d9bf0の青） */
    color: #ffffff;
    border: none;
    padding: 12px;
    border-radius: 9999px;
    font-weight: bold;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.2s;
    width: 100%;
}

.btn:hover {
    background-color: #272c30;
}
</style>
</head>

<body>
    <div class="window-overlay">
        <div class="window-content passInput">
            <div class="window-header">
                ユーザー認証
            </div>
            
            <div id="error-message">
                @if (session('error'))
                    {{ session('error') }}
                @endif
            </div>

            <div id="success-message">
                @if (session('success'))
                    {{ session('success') }}
                @endif
            </div>
            
            <form action="/syoseki/usercheck" method="post" class="login-form">
                @csrf
                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="name">ユーザー名:</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autocomplete="off">
                </div>
                
                <div class="form-group" style="margin-bottom: 25px;">
                    <label for="pass">パスワード:</label>
                    <input type="password" id="pass" name="pass" required>
                </div>
                
                <button type="submit" class="btn">送信する</button>
            </form>
        </div>
    </div>
</body>
</html>

