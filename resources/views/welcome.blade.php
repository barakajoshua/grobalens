<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Grabalens</title>

        
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100">
     <header class="bg-white text-black py-4 px-16 items-center flex justify-between fixed top-0 left-0 right-0 shadow-lg">
        <img src={{ asset('allimg/logo.png') }} alt=""> 
        <div>
            <ul class="flex justify-end">
                <li class="inline-block mr-8"><a href="{{ route('home') }}" >Home</a></li>
                <li class="inline-block mr-8"><a href="{{ route('register') }}" >Register</a></li>
                <li class="inline-block mr-8"><a href="{{ route('login') }}">Login</a></li>
            </ul>
        </div>
    </header>

    <section class="flex justify-center items-center py-28">
        <div class="text-center">
             <h1 class="text-4xl font-bold">Welcome to GrabALens </h1>
            <p class="text-gray-600 mt-4 w-3/4 items-center">Discover amazing stories, insights, and ideas from our community of writers. Explore topics that matter to you and join the conversation.</p>
   
        </div>
    </section>
     
        
      
    </body>
</html>



{{-- 
  @foreach ($allblogs as $eachElement )
            <li>{{ $eachElement->title }}</li>
            <li>{{$eachElement->content}}</li>
            <li><strong>Author </strong> {{$eachElement->author}}</li>
            @if ($eachElement->image)
                <img src="{{ asset('storage/' . $eachElement->image) }}" alt="Blog Image" style="width: 100px; height: 100px;"> 
            @endif
        @endforeach
         --}}