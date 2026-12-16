@extends('layouts.app')

@section('title', 'Edit Produk')
@section('page_title', 'Produk & Stok')

@section('content')
    @include('products._form', ['product' => $product])
@endsection
