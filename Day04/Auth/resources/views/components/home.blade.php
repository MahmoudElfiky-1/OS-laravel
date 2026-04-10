@extends('components.layout')
@section('title','Home')
@section('content')
<x-navbar></x-navbar>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h1 class="text-center">Welcome Back!</h1>
            <p class="text-center">You are logged in. Enjoy your stay!</p>
        </div>
    </div>
</div>
@endsection
