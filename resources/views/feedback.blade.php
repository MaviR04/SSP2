<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif
    <h2>Feedback</h2>
    <form action="/feedback" method="post">
        @csrf
        <input type="text" name="name" placeholder="Your Name">
        <input type="text" name="comments" placeholder="comments">
        <button type="submit">Submit</button>
    </form>
</body>
</html>