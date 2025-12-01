@extends('master')
@section('pageTitle', 'Author Registration')
@section('content')
    <a href="/authorForm/en">En</a> | <a href="/authorForm/id">Id</a>
    <h2>{{__('formPenulis.title')}}</h2>
    <form action="/authorProcess" method="POST">
        @csrf
        {{__('formPenulis.input.name')}} : <input type="text" name="name" /><br /><br />
        {{__('formPenulis.input.email')}} : <input type="email" name="email" /><br /><br />
        <input type="submit" value="{{__('formPenulis.input.send')}}" />
    </form>
@endsection