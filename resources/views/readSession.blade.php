@extends('master')
@section('pageTitle', 'Read Session')
@section('content')
    <h2>Read Session</h2>
    <h3>{{session('author')}}</h3>
@endsection