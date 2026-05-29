<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>書籍</title>
</head>
<body>
    <h1>ユーザー情報を入力してください</h1>
    <form action="/login" method="post">
        @csrf
        氏名<input type="text" name="userName" required><br>
        パスワード<input type="password" name="pass" required><br>
        <input type="submit" value="ログイン">
    </form> 
</body>
</html>