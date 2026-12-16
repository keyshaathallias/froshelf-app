@extends('layouts.app')

@section('title', 'Edit Supplier')
@section('page_title', 'Supplier')

@section('content')
    @include('suppliers._form', ['supplier' => $supplier])
@endsection
