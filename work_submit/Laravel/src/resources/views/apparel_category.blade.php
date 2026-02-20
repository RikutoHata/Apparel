@extends('layouts.app')

@section('content')

<h2>{{ $category->name }} 商品一覧</h2>

@if($products->isEmpty())
    <p>このカテゴリには商品がありません。</p>
@else
    @foreach($products as $product)
        <div>
            <p>{{ $product->image_path}}</p>
            <p>{{ $product->name }}</p>
            <p>¥{{ $product->price }}</p>
        </div>
    @endforeach
@endif

@endsection