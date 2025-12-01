<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App;

use App\Models\Author;

class ArticleController extends Controller
{
    function home(){
        return view('home');
    }

    function authorForm($lang = 'en'){
        App::setLocale($lang);

        return view('authorForm');
    }

    function authorProcess(Request $request){
        //tambahkan validasi sebelum disimpan
        $author = new Author();
        $author->name = $request->name;
        $author->email = $request->email;
        $author->save();

        return 'Registration success';

    }

    function createSession(){
        session(['author' => 'dipa']);

        return 'Session created';
    }

    function readSession(){
        return view('readSession');
    }

    function deleteSession(){
        session()->forget('author');

        return 'Session deleted';
    }

    function flashSession(){
        session()->flash('author','Dipa');

        return 'Flash session created';
    }

    function loginForm(){
        return view('login');
    }

    function loginProcess(Request $request){
        $author = Author::where('email', $request->email)->first();

        if(!$author){
            return "Email not registered!";
        }

        // simpan login session
        session(['author_id' => $author->id]);
        session(['author_name' => $author->name]);

        return redirect('/home');
    }

    function logout(){
        session()->forget(['author_id', 'author_name']);
        return redirect('/login');
    }

    function articleForm(){
        return view('articleForm');
    }

    function articleProcess(Request $request){
        $article = new \App\Models\Article();
        $article->title = $request->title;
        $article->articleContent = $request->articleContent;
        $article->author_id = session('author_id');
        $article->save();

        return "Article submitted!";
    }
}
