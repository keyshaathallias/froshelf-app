@extends('layouts.app')

@section('title', 'Edit Pelanggan')
@section('page_title', 'Pelanggan')

@section('content')
    @include('customers._form', ['customer' => $customer])
@endsection
