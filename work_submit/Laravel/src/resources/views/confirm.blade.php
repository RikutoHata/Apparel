<html>
    <head>
        <title>確認画面</title>
        <link rel="stylesheet" href="{{asset('css/register.css')}}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    </head>

    <body>
         <div id="login_form">
            <p class="login_title">登録内容の確認</p>
            @if($errors->has('login_error'))
             <div class="error" style="color:red; margin-bottom: 15px;">
                {{$errors->first('login_error')}}
             </div>
            @endif
            <form method="post" action="{{route('register.complete')}}">
            @csrf
                <label class="input_label" for="email">メールアドレス</label>
                <br>
                <input class="text_input" name="email" style="margin-bottom: 40px;" id ="email" type="email" value="{{$data['email']}}" readonly>
                <br>
                <label class="input_label" for="password">パスワード</label>
                <br>
                <input class="text_input" style="margin-bottom: 40px;" name="password" id ="password" type="password" value="{{$data['password']}}"  >
                <br>
                <div class="button_group">
                    <input class="submit_btn_complete" type="submit" value="登録">
                    <br>
                    <button class="back_btn" type="button" onclick="location.href='{{ route('register.back') }}'">戻る</button>
                </div>
            </form>
        </div> 
    </body>
        
</html>