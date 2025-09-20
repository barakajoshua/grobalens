<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Laravel</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="w-full bg-white">
        <header class="w-full px-20 py-4 border-b border-gray-200 flex justify-between">
        <h1 class="text-amber-600 text-lg font-bold">Imboni.net</h1>
        <div class="flex space-x-5">
            <div><a href="/dashboard/"><button class="text-gray-500 hover:text-amber-600 rounded-2xl cursor-pointer">new Blog</button> </a></div>
            <div><a href="/dashboard"><button class="text-gray-500 hover:text-amber-600 rounded-2xl cursor-pointer">Blogs</button> </a></div>
            <div><a href="/logout"><button class="text-gray-500 hover:text-amber-600 rounded-2xl cursor-pointer">Log out</button> </a></div>
        </div>
       </header>

        <section>
            <div class="bg-white  p-2 w-full h-screen flex justify-center items-center">
                 @if ($errors->any())
          <center>
            <div class="bg-red-100 w-1/3 z-50 mt-10 text-red-700 p-3 rounded mb-4">
             <ul>
            @foreach ($errors->all() as $error)
                <li>! {{ $error }}</li>
            @endforeach
        </ul>
         </div>
          </center>
        @endif
                <div class="text-center p-6  bg-white rounded-lg">
                <h1 class="text-2xl font-bold text-gray-600">Create new content on <span><a href="/" class="text-amber-600">Imboni.net</a></span> </h1>
                <br>
                <form action="{{ route('makeBlog',$author->id) }}" method="POST" enctype="multipart/form-data">
                   @csrf
                   <div class="grid md:grid-cols-2 lg:grid-cols-2 sm:grid-cols-1 gap-5">
                   <div class="space-y-4">
                   <div><input type="text" name="title" placeholder="Blog Title*" class="w-full px-5 py-2 border border-gray-300 rounded-lg" required></div> 
                   <div><input type="text" name="shortdesc" placeholder="Short description*" class="w-full px-5 py-2 border border-gray-300 rounded-lg" required></div>
                   <div><input type="text" name="category" placeholder="Category*" class="w-full px-5 py-2 border border-gray-300 rounded-lg" required></div>
                   <div><input type="file" class="w-full px-5 py-2 border border-gray-300 rounded-lg" name="image"></div>
                   <button type="submit" class="w-full bg-amber-600 text-white p-2 rounded-lg cursor-pointer hover:bg-amber-700">Save Blog</button>
                   </div>
                   <div><textarea name="content" placeholder="Write your full blog* " class="w-full h-full px-5 py-2 border border-gray-300 rounded-lg" required></textarea></div> 
                   </div>
               </form>
            </div>
        </section>
        <footer class="w-full p-4 bg-gray-600 flex justify-center">

        </footer>

       
    
    </body>
</html>



{{--        'title'     => 'required|string|max:255',
            'shortdesc'    => 'required|string|max:255',
            'category'  => 'required|string|max:255',
            'image'     => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
            'content' => 'required|string' --}}
