@extends('layouts.app')

@section('title', 'Tambah Kategori')
@section('page_title', 'Kategori')

@section('content')
    @include('categories._form', ['category' => null])
@endsection
