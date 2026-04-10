@extends('components.layout.layout')
@section('title', 'Home Page')

@section('content')
    <div class="container mt-5">
        <h1 class="text-center mb-4">Welcome to the User Management System</h1>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <p class="card-text">This is a simple Laravel application to manage users. You can create, view, edit, and delete users from the database.</p>
                        <a href="{{ route('users.index') }}" class="btn btn-primary">View Users</a>
                        <a href="{{ route('users.create') }}" class="btn btn-success">Create User</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
