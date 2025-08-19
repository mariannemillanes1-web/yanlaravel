<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link hre="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            text-align: center;
        }
        h1 {
            background-color: #007BFF;
            color: white;
            padding: 20px 0;
            margin: 0;
            font-size: 2rem;
        }
        nav {
            background-color: #333;
            padding: 10px 0;
        }
        nav a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-size: 2rem;
            padding: 8px 12px;
            transition: background-color 0.3s;
        }
        nav a:hover {
            background-color: #007BFF;
            border-radius: 5px;
        }
    </style>

    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body>

    <h1>Welcome To My Page</h1>

    <nav class="navbar  navbar-expand-lg bg-seconday">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
        <a class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a>
        <a class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a>
        <a class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a>
    </ul>
    </div>
    </div>
    </nav>
        

    <script src="public/js/bootstrap.bundle.min.js"></script>
</body>
</html>