@extends('layouts.app')

@section('title', 'Tambah Pelanggan')
@section('page_title', 'Pelanggan')

@section('content')
    @include('customers._form', ['customer' => null])
@endsection
