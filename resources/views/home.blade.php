<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    @auth
    <p>Congrats you are log in</p>
    <form action="/logout" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
    <div style="border: 3px solid black;">
        <h2> Create Post</h2>
        <form action="/create-post" method="POST">
            @csrf
            <input type="text" name="title" placeholder="Enter your title">
            <textarea name="body" placeholder="Body content..."></textarea>
            <button type="submit">Create Post</button>
        </form>
    </div>


    <div style="border: 3px solid black;">
        <h2>All Posts</h2>
        @foreach ($posts as $post)
       <div style="background-color: gray; padding: 10px; margin:10px">
            <h3>{{ $post['title'] }}</h3>
            <p>{{ $post['body'] }}</p>
            <p>By: {{ $post['user']['name'] }}</p>
            <p><a href="/edit-post/{{ $post->id}}">Edit Post</a></p>
            <form action="/delete-post/{{ $post->id }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Delete Post</button>
            </form>
        </div>
        @endforeach

    </div>
    @else
     <div style="border: 3px solid black;">
        <h2>Register</h2>
        <form action="/register" method="POST">
             @csrf
            <input type="text" name="name" placeholder="Enter your name">
            <input type="email" name="email" placeholder="Enter your email">
            <input type="password" name="password" placeholder="Enter your password">
            <button type="submit">Register</button>
        </form>

    </div>
    <div style="border: 3px solid black;">
        <h2> Login </h2>
        <form action="/login" method="POST">
             @csrf
            <input type="text" name="loginname" placeholder="Enter your name">
            <input type="password" name="loginpassword" placeholder="Enter your password">
            <button type="submit">Login</button>
        </form>

    </div>

    @endauth

    
   
</body>
</html>