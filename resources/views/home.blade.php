<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
   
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
            font-size: 1rem;
            padding: 8px 12px;
            transition: background-color 0.3s;
        }
        nav a:hover {
            background-color: #007BFF;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <h1>Welcome To Home Page</h1>
    <nav>
        <a href="{{ route('welcome') }}">Welcome</a>
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('about') }}">About</a>
        <a href="{{ route('contact') }}">Contact</a>
    </nav>

</body>
</html>
