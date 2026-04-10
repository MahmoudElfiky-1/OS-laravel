@extends('components.layout')
@section('title','Product Details')
@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Product Details</h3>
                    </div>
                    <div class="card-body">
                        <h4>Name: {{ $product->name }}</h4>
                        <p>Price: {{ $product->price }}</p>
                        <p>Description: {{ $product->description }}</p>
                        <a href="{{ route('products.index') }}" class="btn btn-secondary">Back to List</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection()
