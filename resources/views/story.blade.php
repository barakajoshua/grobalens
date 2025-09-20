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
    <body class="flex justify-center items-center bg-white">
        <script>
         
        </script>
        <div class="container p-6  bg-white rounded-lg">
        <a href="/" class="cursor-pointer"><button>← Back</button></a>

       <div class="">
        <div>
          <img src="{{ asset('storage/' . $realBlog->image) }}" alt="Featured blog" class=""/>
        </div>
        <div>
        <h1 class="text-xl font-bold mt-5">{{$realBlog->title}}</h1>
        <p class="text-lg mt-10">{{ $realBlog->content }} </p>
        <p>Written by  {{ $realBlog->author }} </p>
        <div class="mt-10 space-x-3"><button class="text-mber-600">Back</button><button class="text-blue-500">Share</button> </div>
       
        </div>
        </div>



      </div>
           
        </body>
</html>
