@extends('layouts.app')

@section('title', '商品登録')

@section('content')
    <div class="register">
        <h1 class="register__title">商品登録</h1>

        <form class="register__form" action="/products" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label class="form-group__label">商品名 <span class="form-group__required">必須</span></label>
                <input type="text" name="name" class="form-group__input" placeholder="商品名を入力">
            </div>

            <div class="form-group">
                <label class="form-group__label">値段 <span class="form-group__required">必須</span></label>
                <input type="number" name="price" class="form-group__input" placeholder="値段を入力">
            </div>

            <div class="form-group">
                <label class="form-group__label">商品画像 <span class="form-group__required">必須</span></label>
                <input type="file" name="image" class="form-group__file">
            </div>

            <div class="form-group">
                <label class="form-group__label">季節 <span class="form-group__required">必須</span> <span class="form-group__note">複数選択可</span></label>
                <div class="form-group__seasons">
                    @foreach ($seasons as $season)
                        <label class="form-group__season">
                            <input type="checkbox" name="seasons[]" value="{{ $season->id }}">
                            {{ $season->name }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="form-group">
                <label class="form-group__label">商品説明 <span class="form-group__required">必須</span></label>
                <textarea name="description" class="form-group__textarea" placeholder="商品の説明を入力"></textarea>
            </div>

            <div class="register__buttons">
                <a href="/products" class="register__back">戻る</a>
                <button type="submit" class="register__submit">登録</button>
            </div>
        </form>
    </div>
@endsection