@extends('layouts.app')

@section('title', '商品詳細')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/show.css') }}">
@endsection

@section('content')
    <div class="show">
        <p class="show__breadcrumb">
            <a href="/products">商品一覧</a> ＞ {{ $product->name }}
        </p>

        <div class="show__container">
            <div class="show__left">
                <div class="show__image">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                </div>
            </div>

            <div class="show__right">
                <form id="updateForm" action="/products/{{ $product->id }}/update" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label class="form-group__label">商品名</label>
                        <input type="text" name="name" class="form-group__input" value="{{ old('name', $product->name) }}">
                        @error('name')
                            <p class="form-group__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-group__label">値段</label>
                        <input type="number" name="price" class="form-group__input" value="{{ old('price', $product->price) }}">
                        @error('price')
                            <p class="form-group__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-group__label">季節</label>
                        <div class="form-group__seasons">
                            @foreach ($seasons as $season)
                                <label class="form-group__season">
                                    <input type="checkbox" name="seasons[]" value="{{ $season->id }}"
                                        {{ in_array($season->id, old('seasons', $product->seasons->pluck('id')->toArray())) ? 'checked' : '' }}>
                                    {{ $season->name }}
                                </label>
                            @endforeach
                        </div>
                        @error('seasons')
                            <p class="form-group__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-group__label">商品画像</label>
                        <input type="file" name="image" class="form-group__file">
                        @error('image')
                            <p class="form-group__error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-group__label">商品説明</label>
                        <textarea name="description" class="form-group__textarea">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <p class="form-group__error">{{ $message }}</p>
                        @enderror
                    </div>
                </form>
            </div>
        </div>

        <div class="show__buttons">
            <a href="/products" class="show__back">戻る</a>
            <button type="submit" form="updateForm" class="show__submit">変更を保存</button>

            <form action="/products/{{ $product->id }}/delete" method="POST" class="show__delete-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="show__delete">🗑️</button>
            </form>
        </div>
    </div>
@endsection