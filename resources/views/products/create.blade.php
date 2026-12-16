@extends('layouts.app')

@section('title', 'Tambah Produk')
@section('page_title', 'Produk & Stok')

@section('content')
    @include('products._form', ['product' => null])
@endsection
