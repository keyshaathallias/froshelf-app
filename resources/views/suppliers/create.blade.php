@extends('layouts.app')

@section('title', 'Tambah Supplier')
@section('page_title', 'Supplier')

@section('content')
    @include('suppliers._form', ['supplier' => null])
@endsection
