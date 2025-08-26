<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        body{
            background-color: #f5f5f5;
            font-family: sans-serif;
        }

        h1{
            color: #333;
        }
    </style>
</head>
<body>
    <h1>Welcome, {{ $name }}</h1>

    <h3>hobbies</h3>
    <ul>
        @foreach ($hobbies as $hobby)
        <li>{{ $hobby }}</li>
        @endforeach
    </ul>
</body>
</html>