@extends('components.layout.layout')
@section('title', 'All Users')
@section('content')
    <div class="container mt-5">
        <h1 class="text-center mb-4">All Users</h1>
        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Users List</h5>
                        <a href="{{ route('users.create') }}" class="btn btn-success btn-sm">
                            <i class="bi bi-plus-circle"></i> Add User
                        </a>
                    </div>
                    <div class="card-body">
                        @if($users->count() > 0)
                            <table class="table table-bordered table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                        <tr>
                                            <td>{{ $user->id }}</td>
                                            <td>{{ $user->name }}</td>
                                            <td>{{ $user->email }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-center text-muted">No users found.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
