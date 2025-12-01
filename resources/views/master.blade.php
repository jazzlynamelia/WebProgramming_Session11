<!DOCTYPE html>
<html>
    <head>
        <title>@yield('pageTitle')</title>
    </head>
    <body>
        <h1>ONLINE STORY</h1>
        <hr />
        <a href="/home">Home</a> | 
        <a href="/authorForm">Author Form</a> | 
        <a href="/articleForm">Article Form</a> |

        @if(session()->has('author_id'))
            Welcome, {{ session('author_name') }} |
            <a href="/logout">Logout</a>
        @else
            <a href="/login">Login</a>
        @endif

        <p>
            @yield('content')
        </p>

        <p>
            <hr />
            <small>Copyright &copy {{date('Y')}} Online Story</small>
        </p>
    </body>
</html>
