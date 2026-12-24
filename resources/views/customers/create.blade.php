@extends('layouts.app')

@section('title', 'Tambah Reseller')
@section('page_title', 'Reseller')

@section('content')
    @include('customers._form', ['customer' => null])
@endsection
