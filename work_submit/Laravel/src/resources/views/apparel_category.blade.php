<html>

<head>
    <title>TOPページ</title>
    <link rel="stylesheet" href="{{asset('css/apparel_top.css')}}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
</head>

<body>
    <header class="top_area">
        <div class="header_list">
            <div class="start_section"></div>
            <div class="center_section"></div>
            <div class="end_section">
                <ul class="header_ul">
                    @auth
                    <li class="header_li">
                        <a class="li_a" href="#" onclick="event.preventDefault(); document.getElementById('logout').submit();">ログアウト</a>
                    </li>
                    <form id="logout" action="{{route('logout')}}" method="post" style="display: none;">
                        @csrf
                    </form>

                    <li class="header_li">
                        <a class="li_a" href="">マイページ</a>
                    </li>

                    <li class="header_li">
                        <a class="li_a" href="">お知らせ</a>
                    </li>
                    @else
                    <li class="header_li">
                        <a class="li_a" href="{{ route('login.form') }}">ログイン</a>
                    </li>
                    <li class="header_li">
                        <a class="li_a" href="{{ route('register') }}">新規登録</a>
                    </li>
                    <li class="header_li">
                        <a class="li_a" href="">お知らせ</a>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </header>

    <div id="container">
        <h1 class="category_title">{{$category->name}}</h1>
        <div id="triple_div_parent">
            <div class="products">
                @foreach($products as $product)
                <div class="product_card">
                    <div class="product_image">
                        @if($product->image_path)
                        <img src ="{{asset($product->image_path)}}" alt="">
                        @endif
                    </div>
                    <div class="product_info">
                        <p>{{$product->name}}</p>
                        <p>{{$product->price}}円</p>
                        <p>サイズ:{{$product->size}}</p>
                        <p>カラー:{{$product->color}}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</body>

</html>