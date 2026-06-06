@extends('layouts.app')

@section('title', '商品一覧')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
@endsection

@section('content')
    <div class="product-list">
        <div class="product-list__head">
            @if (!empty($keyword))
                <h1 class="product-list__title">"{{ $keyword }}"の商品一覧</h1>
            @else
                <h1 class="product-list__title">商品一覧</h1>
                <a href="/products/register" class="product-list__add-btn">+ 商品を追加</a>
            @endif
        </div>

        <div class="product-list__body">
            <div class="product-list__sidebar">
                <form action="/products/search" method="GET" class="search-form">
                    <input type="text" name="keyword" class="search-form__input" placeholder="商品名で検索" value="{{ $keyword ?? '' }}">
                    <button type="submit" class="search-form__button">検索</button>

                    <p class="search-form__label">価格順で表示</p>
                    <select name="sort" class="search-form__select" onchange="this.form.submit()">
                        <option value="">価格で並び替え</option>
                        <option value="high" {{ ($sort ?? '') === 'high' ? 'selected' : '' }}>高い順に表示</option>
                        <option value="low" {{ ($sort ?? '') === 'low' ? 'selected' : '' }}>低い順に表示</option>
                    </select>
                </form>

                @if (!empty($sort))
                    <div class="sort-tag">
                        <span class="sort-tag__text">{{ $sort === 'high' ? '高い順に表示' : '低い順に表示' }}</span>
                        <a href="/products/search?keyword={{ $keyword ?? '' }}" class="sort-tag__remove">⊗</a>
                    </div>
                @endif
            </div>

            <div class="product-list__main">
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

                <div class="product-list__pagination">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection