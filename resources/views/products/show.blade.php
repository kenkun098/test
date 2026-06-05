@extends('layouts.app')

@section('title', '商品詳細')

@section('content')
    <h1>商品詳細</h1>

    <p>商品名: {{ $product->name }}</p>
    <p>値段: ¥{{ $product->price }}</p>
    <p>商品説明: {{ $product->description }}</p>

    <p>季節:
        @foreach ($product->seasons as $season)
            {{ $season->name }}
        @endforeach
    </p>

    <div>
        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="300">
    </div>
@endsection