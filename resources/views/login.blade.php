@extends('master')
@section('pageTitle', 'Login')
@section('content')
    <h2>Login</h2>
    <form action="/loginProcess" method="POST">
        @csrf
        Email: <input type="email" name="email"><br><br>
        <input type="submit" value="Login">
    </form>
@endsection
