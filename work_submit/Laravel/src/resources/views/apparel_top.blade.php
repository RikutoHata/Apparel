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

    <div class="search_area">
        <form action="" method="get">
            @csrf
            <input type="text" name="keyword" placeholder="キーワード検索">
            <button type="submit">検索</button>
        </form>
    </div>

    <div class="tab_area">
        <a class="tab active" data-tab="products">商品一覧 </a>
        <a class="tab" data-tab="favorites">お気に入り</a>
        <a class="tab" data-tab="categories">カテゴリ</a>
    </div>

    <div class="tab_content">
        <div id="products" class="content active">
            <div class="filter_area">
                <button class="filter_btn">フィルター</button>
            </div>
            商品一覧エリア
        </div>
        <div id="favorites" class="content">
            お気に入りエリア
        </div>
        <div id="categories" class="content">
            カテゴリーエリア
        </div>
    </div>
    <script src="{{ asset('js/top.js') }}"></script>
</body>

</html>