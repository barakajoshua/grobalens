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
    <body class="bg-white">
      @if ($errors->any())
          <center>
            <div class="bg-red-100 w-1/3 absolute top-5  z-50 mt-10 text-red-700 p-3 rounded mb-4">
             <ul>
            @foreach ($errors->all() as $error)
                <li>! {{ $error }}</li>
            @endforeach
        </ul>
         </div>
          </center>
        @endif
        
      <div class="bg-white  p-2 w-full h-screen flex justify-center items-center">
        <div class="text-center p-6  bg-white rounded-lg">
        <h1 class="text-2xl font-bold text-gray-600">Welcome again on <span><a href="/" class="text-amber-600">Imboni.net</a></span> </h1>
        <br>
        <form action="{{ Route('login.submit') }}" method="POST" class="space-y-4">
        @csrf
        
       <div> <input type="email" name="email" placeholder="Email address" class="w-full px-5 py-2 border border-gray-300 rounded-lg" required></div>
       <div> <input type="password" name="password" placeholder="Password" class="w-full px-5 py-2 border border-gray-300 rounded-lg focus:border in-focus:border-amber-500 " required></div>
       <div class="flex space-x-20 px-2 scale-100 text-gray-600"> <div class="flex space-x-3"><input type="checkbox" name="mycheck" id="mycheck"> <label for="mycheck"><p>Remember me</p></label></div> <div class="text-amber-600"> <u><a href="/forget" class=" underline cursor-pointer ">Forgot password</a></u> </div> </div>
        <button type="submit" class="w-full bg-amber-600 text-white p-2 rounded-lg cursor-pointer hover:bg-amber-700">Signin</button> 
        </form>
        <br>
        <a href="/register" class="text-amber-600">Don't have an account</a>

      </div>

      </div>
      
      
    </body>
</html>
