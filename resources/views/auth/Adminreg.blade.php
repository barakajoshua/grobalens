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
    <body class="flex justify-center items-center h-screen bg-gray-200">
        
      <div class="container p-6  bg-white rounded-lg shadow-md">
        <h1>Bloggers Registration</h1>
        
        <form action="{{ Route('register.create') }}" method="POST" class="space-y-4">
        @csrf
        @if ($errors->any())
          <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
             <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
         </div>
        @endif

        <input type="text" name="name" placeholder="Name" class="w-full p-2 border border-gray-300 rounded" required>
        <input type="email" name="email" placeholder="Email" class="w-full p-2 border border-gray-300 rounded" required>
        <input type="password" name="password" placeholder="Password" class="w-full p-2 border border-gray-300 rounded" required>
        <button type="submit" class="w-full bg-blue-500 text-white p-2 rounded hover:bg-blue-600">Register</button>
           
        </form>
      </div>
      <div>
    
      </div>
        </body>
</html>
