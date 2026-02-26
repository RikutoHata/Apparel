<html>

<head>
    <title>詳細ページ</title>
    <link rel="stylesheet" href="{{asset('css/apparel_product.css')}}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined&display=swap">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
    <header class="top_area">
        <div class="header_list">
            <div class="start_section">
                <button class="back_btn" type="button" onclick="location.href='{{ route('top.back') }}'"></button>
            </div>
            <div class="center_section"></div>
            <div class="end_section">
                <div class="cart">
                    <a href="">
                        <span class="material-symbols-outlined cart_icon">
                            shopping_cart
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div id="products">
        <div class="product_card">
            <div class="product_image">
                @if($product->image_path)
                <a href="{{ route('detail', $product) }}">
                    <img src="{{asset($product->image_path)}}" alt="{{$product->name }}">
                </a>
                @endif
            </div>
            <div class="product_info">
                <div class="name_row">
                    <span class="name_label">商品名:</span>
                    <p class="product_name">{{$product->name}}</p>
                </div>
                <div class="color_button">
                    <div class="color_list">
                        <span class="color-label">カラー：</span>
                        @foreach($product->variants->pluck('color')->unique() as $color)
                        <button class="color_btn circle_btn" data-color="{{$color}}" style="background-color: {{$color}};"></button>
                        @endforeach
                    </div>
                </div>
                <div class="size_section">
                    <span class="size-label">サイズ：</span>
                    <div class="size_list">
                        @foreach($product->variants->pluck('size')->unique() as $size)
                        <button class="size_btn circle_btn" data-size="{{ $size }}">
                            {{ $size }}
                        </button>
                        @endforeach
                    </div>
                </div>
                <p> 価格:{{ $product->variants->min('price') }}円〜</p>
            </div>
        </div>
    </div>
    <script>
        const variants = @json($product -> variants);
    </script>
    <script src="{{ asset('js/apparel_product.js') }}"></script>
</body>

</html>