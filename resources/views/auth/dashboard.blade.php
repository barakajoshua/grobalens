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
    <body class=" h-screen bg-white">
    <header class="w-full px-20 py-4 border-b border-gray-200 flex justify-between">
        <h1 class="text-amber-600 text-lg font-bold">Imboni.net</h1>
        <div class="flex space-x-5">
            <div><a href="/dashboard/createblog/{{ $user->id }}"><button class="text-gray-500 hover:text-amber-600 rounded-2xl cursor-pointer">new Blog</button> </a></div>
            <div><a href="/dashboard"><button class="text-gray-500 hover:text-amber-600 rounded-2xl cursor-pointer">Blogs</button> </a></div>
            <div><a href="/logout"><button class="text-gray-500 hover:text-amber-600 rounded-2xl cursor-pointer">Logount</button> </a></div>
        </div>
    </header>
    
    <section class="p-10">
    @if ($postedBlogs->isEmpty())
        <h1 class="text-lg font-semibold text-gray-600">No posted blog for now</h1>
    @else
        <h1 class="text-xl font-bold mb-6">
            Hi {{ $user->name }}, These are your Blogs
        </h1>

        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200 text-sm">
                <thead class="bg-amber-600 text-white">
                    <tr>
                        <th class="px-4 py-3 text-left">Title</th>
                        <th class="px-4 py-3 text-left">Short Description</th>
                        <th class="px-4 py-3 text-left">Category</th>
                        <th class="px-4 py-3 text-left">Image</th>
                        <th class="px-4 py-3 text-left">Content</th>
                        <th class="px-4 py-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($postedBlogs as $blog)
                        <tr class="odd:bg-gray-100">
                            <td class="px-4 py-3 font-medium">{{ $blog->title }}</td>
                            <td class="px-4 py-3">{{ $blog->shortdesc }}</td>
                            <td class="px-4 py-3">{{ $blog->category }}</td>
                            <td class="px-4 py-3">
                                <img src="{{ asset('storage/' . $blog->image) }}"
                                     alt="Blog Image"
                                     class="h-12 w-12 rounded object-cover">
                            </td>
                            <td class="px-4 py-3 max-w-xs truncate">{{ $blog->content }}</td>
                            <td class="px-4 py-3 space-x-2">
                                <a href=""
                                   class="inline-block px-3 py-1 bg-amber-600 text-white text-xs rounded hover:bg-amber-700">
                                    Update
                                </a>
                                <form action="" 
                                      method="POST" 
                                      class="inline-block"
                                      onsubmit="return confirm('Are you sure you want to delete this blog?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="px-3 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

    
    </body>
</html>


 {{-- 

       --}}