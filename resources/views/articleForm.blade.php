@extends('master')
@section('pageTitle', 'Article Submission')
@section('content')
    <h2>Article Submission</h2>
    <form action="/articleProcess" method="POST">
        @csrf
        Title : <input type="text" name="title" /><br /><br />
        <textarea name="articleContent" rows="30" cols="100">
            type here
        </textarea><br /><br />
        <input type="submit" value="Send" />
    </form>
@endsection