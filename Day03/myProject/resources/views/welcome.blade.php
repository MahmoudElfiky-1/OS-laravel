@extends('components.layout')

@section('title', 'Home - MyStore')



@section('content')
<x-navbar></x-navbar>
<div class="container mt-5">
    <h1>Welcome to MyStore</h1>
    <p>Your one-stop shop for all your needs!</p>
    <a href="{{ route('products.index') }}" class="btn btn-primary">View Products</a>
    <a href="{{ route('products.create') }}" class="btn btn-success">Add New Product</a>
</div>


@endsection
