<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class=" h-screen bg-gray-200">
        <h1>Welcome to the Dashboard 👋</h1>
        {{ $user->name }}
        {{ $user->email }}
        {{ $user->id }}

        <div class="bg-white p-10">
            <h1>Upload content</h1>
            <form action="{{ route('makeBlog') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="text" name="title" placeholder="Title" required>
    <textarea name="content" placeholder="Content" required></textarea>
    <input type="text" name="author" placeholder="Author" required>
    <input type="text" name="category" placeholder="Category" required>
    <input type="hidden" name="user_id" value="{{ auth()->id() }}">

    <input type="file" name="image">

    <button type="submit">Save Blog</button>
</form>

        </div>

        <div> 
            @if($postedBlogs->isEmpty())
                <p>No blogs posted yet.</p>
                
            @else
                <h2>Posted Blogs</h2>
                <ul>
                    @foreach($postedBlogs as $blog)
                        <li>
                            <h3>{{ $blog->title}}</h3>
                            <p>{{ $blog->content }}</p>
                            <p>Author: {{ $blog->author }}</p>
                            <p>Category: {{ $blog->category }}</p>
                            <img src="{{ asset('storage/' . $blog->image) }}" alt="Blog Image" style="max-width: 200px;">
                        </li>
                    @endforeach
                </ul>
        @endif
       
        </div>
    
        </body>
</html>
