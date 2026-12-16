@extends('layouts.app')

@section('title', 'Edit Kategori')
@section('page_title', 'Kategori')

@section('content')
    @include('categories._form', ['category' => $category])
@endsection
