<html>

<head>
    <title>TOPページ</title>
    <link rel="stylesheet" href="{{asset('css/apparel_top.css')}}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined&display=swap">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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

    @include('searchbox')

    <div class="tab_area">
        <a class="tab active" data-tab="products">商品一覧 </a>
        <a class="tab" data-tab="favorites">お気に入り</a>
        <a class="tab" data-tab="categories">カテゴリ</a>
    </div>

    <div class="tab_content">
        <div id="products" class="content active">
            <div class="filter_btn_area">
                <button type="button" name="filter_btn" onclick="toggleFilter()">フィルター</button>
            </div>

            <div class="filter_area" id="filterArea">
                <form method="get" action="">
                    <div class="filter_group">
                        <p>サイズ</p>
                        @php
                        $sizes=['S', 'M', 'L', 'XL'];
                        @endphp

                        @foreach($sizes as $size)
                        <label>
                            <input type="checkbox" name="sizes[]" value="{{$size}}" {{in_array($size, request('sizes', [])) ? 'checked' : ''}}>
                            {{$size}}
                        </label>
                        @endforeach
                    </div>

                    <div class="filter_group">
                        <p>カラー</p>
                        @php
                        $colors=[
                        'red' => 'あか',
                        'pink' => 'ピンク',
                        'orange' => 'オレンジ',
                        'yellow' => 'きいろ',
                        'yellow-green' => 'きみどり',
                        'green' => 'みどり',
                        'light-blue' => '水色',
                        'blue' => 'あお',
                        'purple' => 'むらさき',
                        'brown' => '茶色',
                        'black' => 'くろ',
                        'white' => 'しろ',
                        ];
                        @endphp

                        @foreach($colors as $value => $label)
                        <label>
                            <input type="checkbox" name="colors[]" value="{{$value}}" {{in_array($value, request('colors', [])) ? 'checked' : ''}}>
                            {{$label}}
                        </label>
                        @endforeach
                    </div>

                    <div class="filter_group">
                        <p>価格帯</p>
                        <select name="price_range">
                            <option value="">指定なし</option>
                            <option value="0-5000">~5000円</option>
                            <option value="5000-10000">5000~10,000円</option>
                            <option value="10001-999999">10,000円以上</option>
                        </select>
                    </div>

                    <button type="submit">絞り込み</button>
                </form>
            </div>

            <div class="products">
                @foreach($products as $product)
                <div class="product_card">
                    <div class="product_image">
                        @if($product->image_path)
                        <a href="{{ route('detail', $product) }}">
                            <img src="{{asset($product->image_path)}}" alt="{{$product->name }}">
                        </a>
                        @endif
                    </div>
                    <div class="product_info">
                        <p>{{$product->name}}</p>
                        @auth
                        <span class="material-symbol-outlined favorite-btn {{$product->favorites->isNotEmpty() ? 'fav_on' : 'fav_off'}}" data-id="{{$product -> id}}">favorite</span>
                        @endauth
                        <div class="color_row">
                            <div class="color_list">
                                <span class="color-label">カラー：</span>
                                @foreach($product->variants->pluck('color')->unique() as $color)
                                <span class="color_circle" style="background-color: {{$color}};" title="{{$color}}"></span>
                                @endforeach
                            </div>
                        </div>
                        <p>サイズ:{{$product->variants->pluck('size')->unique()->implode(', ')}} </p>
                        <p> 価格:{{ $product->variants->min('price') }}円〜</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        <div id="favorites" class="content">
            @auth

            @if($favoriteProducts->isEmpty())
            <p>お気に入り登録されている商品はありません。</p>
            @else
            <div class="products">
                @foreach($favoriteProducts as $product)
                <div class="product_card">
                    <div class="product_image">
                        @if($product->image_path)
                        <a href="{{ route('detail', $product) }}">
                            <img src="{{asset($product->image_path)}}" alt="{{$product->name }}">
                        </a>
                        @endif
                    </div>
                    <div class="product_info">
                        <p>{{$product->name}}</p>
                        @auth
                        <span class="material-symbol-outlined favorite-btn {{$product->favorites->isNotEmpty() ? 'fav_on' : 'fav_off'}}" data-id="{{$product -> id}}">favorite</span>
                        @endauth
                        <div class="color_row">
                            <div class="color_list">
                                <span class="color-label">カラー：</span>
                                @foreach($product->variants->pluck('color')->unique() as $color)
                                <span class="color_circle" style="background-color: {{$color}};" title="{{$color}}"></span>
                                @endforeach
                            </div>
                        </div>
                        <p>サイズ:{{$product->variants->pluck('size')->unique()->implode(', ')}} </p>
                        <p> 価格:{{ $product->variants->min('price') }}円〜</p>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            @else
            <p class="favorite-message">
                お気に入り機能はログインすると利用することができます。
            </p>
            @endauth
        </div>

        <div id="categories" class="content">
            <div class="triple_div_parent">
                <div class="triple_div_child">
                    <a class="product_link" href="{{route('category',1) }}">
                        <div class="apparel_product_upper">
                            <div class="image_space"></div>
                            <img src="{{asset('img/apparel_category/ap_cate_2.jpg')}}" class="product_img">
                            <div class="image_space"></div>
                        </div>
                        <div class="apparel_product_bottom">
                            <div class="image_space"></div>
                            <span>Woman</span>
                            <div class="image_space"></div>
                        </div>
                    </a>
                </div>
                <div class="triple_div_child">
                    <a class="product_link" href="{{route('category',2) }}">
                        <div class="apparel_product_upper">
                            <div class="image_space"></div>
                            <img src="{{asset('img/apparel_category/ap_cate_1.jpg')}}" class="product_img">
                            <div class="image_space"></div>
                        </div>
                        <div class="apparel_product_bottom">
                            <div class="image_space"></div>
                            <span>Man</span>
                            <div class="image_space"></div>
                        </div>
                    </a>
                </div>
                <div class="triple_div_child">
                    <a class="product_link" href="{{route('category',3) }}">
                        <div class="apparel_product_upper">
                            <div class="image_space"></div>
                            <img src="{{asset('img/apparel_category/ap_cate_3.jpg')}}" class="product_img">
                            <div class="image_space"></div>
                        </div>
                        <div class="apparel_product_bottom">
                            <div class="image_space"></div>
                            <span>Kids</span>
                            <div class="image_space"></div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <script src="{{ asset('js/top.js') }}"></script>
</body>

</html>