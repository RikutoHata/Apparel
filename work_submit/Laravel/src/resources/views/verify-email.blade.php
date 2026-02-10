<html>

<head>
    <meta charset="UTF-8">
    <title>メール認証</title>
</head>

<body>
    <h1>メールアドレスの確認</h1>

    <p>
        ご登録ありがとうございます。<br>
        ご登録のメールアドレスに確認メールを送信しました。
    </p>

    <p>
        メール内のリンクをクリックして、登録を完了してください。
    </p>

    @if (session('message'))
    <p style="color: green;">
        {{ session('message') }}
    </p>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit">
            認証メールを再送する
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">
            ログアウト
        </button>
    </form>
</body>

</html>