@extends('components.layout')
@section('title', 'All Users')
@section('content')
    <h1>All Users</h1>
    <ul>
        @foreach ($users as $user)
            <li>{{ $user->name }} ({{ $user->email }})</li>
        @endforeach
    </ul>
@endsection
