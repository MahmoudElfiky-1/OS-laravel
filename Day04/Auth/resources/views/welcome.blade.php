@extends('components.layout')
@section('title','welcome')
@section('content')
<x-navbar></x-navbar>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h1 class="text-center">Welcome to Our App</h1>
            <p class="text-center">Please login or register to get started.</p>
        </div>
    </div>
</div>
@endsection
