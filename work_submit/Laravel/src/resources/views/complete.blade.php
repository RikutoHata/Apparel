<html>
    <head>
        <title>仮登録完了</title>
        <link rel="stylesheet" href="{{asset('css/register.css')}}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    </head>

    <body>
        <div id="login_form">
            @csrf
            <p class="login_title">登録が完了致しました!!</p>
            <p class=preregister>ご登録されたメールアドレスに認証メールをお送りいたしました。</p>
            <p class=preregister>メール内のリンクをクリックしてください！</p>
        </div>
    </body>
</html>