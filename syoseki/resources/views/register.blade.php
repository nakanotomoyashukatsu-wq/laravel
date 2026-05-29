<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ユーザー登録</title>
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

        .window-overlay {
            display: flex;
            width: 100%;
            justify-content: center;
            align-items: center;
        }

        .window-content.passInput {
            width: 100%;
            max-width: 450px;
            background-color: #ffffff;
            border: 1px solid #eff3f4;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            overflow: hidden;
            padding: 30px;
            box-sizing: border-box;
        }

        .window-header {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            color: #0f1419;
            margin-bottom: 25px;
        }

        .register-form {
            display: flex;
            flex-direction: column;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            width: 100%;
        }

        .form-group label {
            font-weight: bold;
            color: #1d9bf0;
            font-size: 14px;
            margin-bottom: 5px;
        }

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

        .form-group input:focus {
            border-color: #1d9bf0;
            background-color: #ffffff;
            box-shadow: 0 0 0 2px rgba(29, 155, 240, 0.1);
        }

        #error-message {
            color: #f4212e;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 15px;
            text-align: center;
            min-height: 20px;
        }

        /* 成功メッセージ（緑色で表示） */
        #success-message {
            color: #00ba7c; /* Twitterの成功緑 */
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 15px;
            text-align: center;
            min-height: 20px;
        }

        .btn {
            background-color: #0f1419;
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

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #536471;
        }

        .login-link a {
            color: #1d9bf0;
            text-decoration: none;
            font-weight: bold;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="window-overlay">
        <div class="window-content passInput">
            <div class="window-header">
                ユーザー登録
            </div>

            <div id="error-message">
                @if (session('error'))
                    {{ session('error') }}
                @endif
            </div>

            <form action="/register" method="post" class="register-form">
                @csrf
                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="name">ユーザー名:</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autocomplete="off">
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="pass">パスワード:</label>
                    <input type="password" id="pass" name="pass" required>
                </div>

                <div class="form-group" style="margin-bottom: 25px;">
                    <label for="pass_confirm">パスワード(再入力):</label>
                    <input type="password" id="pass_confirm" name="pass_confirm" required>
                </div>

                <button type="submit" class="btn">登録する</button>
            </form>

            <div class="login-link">
                既にアカウントをお持ちの方は <a href="/login">こちら</a>
            </div>
        </div>
    </div>
</body>
</html>