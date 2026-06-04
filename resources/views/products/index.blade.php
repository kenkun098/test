@extends('layouts.app')

@section('title', '商品一覧')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endsection

@section('content')
    <div class="product-list">
        <div class="product-list__head">
            <h1 class="product-list__title">商品一覧</h1>
            <a href="/products/register" class="product-list__add-btn">+ 商品を追加</a>
        </div>

        <div class="product-list__grid">
            @foreach ($products as $product)
                <a href="/products/detail/{{ $product->id }}" class="product-card">
                    <div class="product-card__image">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    </div>
                    <div class="product-card__info">
                        <span class="product-card__name">{{ $product->name }}</span>
                        <span class="product-card__price">¥{{ $product->price }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
@endsection