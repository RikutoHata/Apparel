<html>

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="{{asset('css/register.css')}}">
    <title>メール認証</title>
</head>

<body>
    <h1 class="anounce_complete">メールアドレスの確認</h1>

    <p class="anounce_complete">
        ご登録ありがとうございます。<br>
        ご登録のメールアドレスに確認メールを送信しました。
    </p>

    <p class="anounce_complete">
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

</body>

</html>