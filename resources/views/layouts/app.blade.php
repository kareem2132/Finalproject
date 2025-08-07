<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel App')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #1a1a1a;
            color: #fff;
        }
        .navbar {
            background-color: #1a1a1a;
            color: white;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #333;
        }
        .navbar .app-title {
            font-size: 18px;
        }
        .navbar .nav-links a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
        }
        .navbar .nav-links a:hover {
            text-decoration: underline;
        }
        .container {
            padding: 20px;
            background-color: #1a1a1a;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="app-title">Articles App</div>
        <div class="nav-links">
            <a href="{{ route('articles.index') }}">My Articles</a>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>
    </div>

    <main class="container">
        @yield('content')
    </main>
</body>
</html>