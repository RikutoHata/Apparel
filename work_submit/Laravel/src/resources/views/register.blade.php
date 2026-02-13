<html>
    <head>
        <title>新規登録</title>
        <link rel="stylesheet" href="{{asset('css/register.css')}}">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    </head>

    <body>
         <div id="login_form">
            <p class="login_title">新規登録</p>
            @if($errors->has('login_error'))
             <div class="error" style="color:red; margin-bottom: 15px;">
                {{$errors->first('login_error')}}
             </div>
            @endif
            <form method="post" action="{{route('register.confirm')}}">
            @csrf
                <label class="input_label" for="email">メールアドレス</label>
                <br>
                <input class="text_input" name="email" style="margin-bottom: 40px;" id ="email" type="email" required maxlength="254" value="{{old('email', session('form_data.email'))}}">
                @error('email')
                <div class="error" style="color:red; margin-bottom: 3px;">{{$message}}</div>
                @enderror
                <br>
                <label class="input_label" for="password">パスワード</label>
                <br>
                <input class="text_input" style="margin-bottom: 40px;" name="password" id ="password" type="password" required maxlength="12">
                @error('password')
                <div class="error" style="color:red; margin-bottom: 15px;">{{$message}}</div>
                @enderror
                <br>
                <input class="submit_btn" type="submit" value="確認画面へ">
                <br>
            </form>
        </div>   
    </body>
</html>