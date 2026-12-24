@extends('layouts.app')

@section('title', 'Edit Reseller')
@section('page_title', 'Reseller')

@section('content')
    @include('customers._form', ['customer' => $customer])
@endsection
