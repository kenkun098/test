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

        <form id="updateForm" action="/products/{{ $product->id }}/update" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="show__container">
                <div class="show__left">
                    @if (!$errors->any())
                        <div class="show__image">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                        </div>
                    @endif
                    <div class="show__file">
                        <input type="file" name="image">
                        @error('image')
                            <p class="form-group__error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="show__right">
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
                            @php
                                $checkedSeasons = old('seasons', $errors->any() ? [] : $product->seasons->pluck('id')->toArray());
                            @endphp
                            @foreach ($seasons as $season)
                                <label class="form-group__season">
                                    <input type="checkbox" name="seasons[]" value="{{ $season->id }}"
                                        {{ in_array($season->id, $checkedSeasons) ? 'checked' : '' }}>
                                    {{ $season->name }}
                                </label>
                            @endforeach
                        </div>
                        @error('seasons')
                            <p class="form-group__error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-group show__description">
                <label class="form-group__label">商品説明</label>
                <textarea name="description" class="form-group__textarea">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <p class="form-group__error">{{ $message }}</p>
                @enderror
            </div>
        </form>

        <div class="show__buttons">
            <a href="/products" class="show__back">戻る</a>
            <button type="submit" form="updateForm" class="show__submit">変更を保存</button>

            <form action="/products/{{ $product->id }}/delete" method="POST" class="show__delete-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="show__delete">
                    <img src="data:image/svg+xml;charset=utf-8,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23e60000' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='3 6 5 6 21 6'/%3E%3Cpath d='M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2'/%3E%3Cline x1='10' y1='11' x2='10' y2='17'/%3E%3Cline x1='14' y1='11' x2='14' y2='17'/%3E%3C/svg%3E" alt="削除">
                </button>
            </form>
        </div>
    </div>
@endsection