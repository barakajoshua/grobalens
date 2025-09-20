<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Grabalens</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white">

    <!-- Navigation -->
    <nav class="bg-white fixed top-0 z-50 w-full px-10 py-4 flex justify-between items-center border-b border-gray-200">
        <div class="flex items-center space-x-2">
            <span class="font-bold text-xl"><span><a href="/" class="text-amber-600">Imboni.net</a></span></span>
        </div>
        <div class="flex space-x-4 items-center">
            <a href="/login" class="text-gray-700 hover:text-amber-600">Log in</a>
            <a href="/register" class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700">Sign up</a>
        </div>
    </nav>

    <!-- Featured Post -->
    <section class="mt-20 relative">
        <div class="w-full h-[60vh] md:h-[70vh] rounded-3xl overflow-hidden relative">
            <img src="{{ asset('storage/' . $latestInserted->image) }}" 
                 alt="Featured blog" 
                 class="w-full h-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent"></div>
            <div class="absolute bottom-10 left-10 text-white max-w-2xl space-y-4">
                <p class="text-sm uppercase tracking-widest">Featured</p>
                <h1 class="text-3xl md:text-5xl font-bold">{{ $latestInserted->title }}</h1>
                <p class="text-lg md:text-xl">{{ $latestInserted->shortdesc }}</p>
                <a href="/fullcontent/{{ $latestInserted->id }}" 
                   class="inline-block px-6 py-3 bg-amber-600 rounded-lg hover:bg-amber-700">
                   Read More →
                </a>
            </div>
        </div>
    </section>

    <!-- Recent Blogs -->
    <section class="px-6 md:px-16 py-16">
        <h2 class="text-2xl font-bold mb-8">Recent blog posts</h2>
        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($allblogs as $eachElement)
                <a href="/fullcontent/{{ $eachElement->id }}" class="group">
                    <div class="rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition">
                        <img src="{{ asset('storage/' . $eachElement->image) }}" 
                             alt="{{ $eachElement->title }}" 
                             class="w-full h-48 object-cover group-hover:scale-105 transition">
                        <div class="p-5 space-y-3">
                            <h3 class="text-xl font-semibold group-hover:text-amber-600">
                                {{ $eachElement->title }}
                            </h3>
                            <p class="text-gray-600 text-sm line-clamp-3">{{ $eachElement->shortdesc }}</p>
                            <div class="flex items-center text-xs text-gray-500 space-x-2 pt-2">
                                <span>{{ $eachElement->author }}</span>
                                <span>•</span>
                                <span>{{ $eachElement->created_at->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Load More button -->
        <div class="text-center mt-10">
            <button class="px-6 py-3 bg-gray-200 rounded-lg hover:bg-gray-300">Loading more...</button>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-black text-gray-400 py-16 px-6 md:px-20">
        <div class="grid gap-10 md:grid-cols-4">
            <div>
                <h3 class="text-white font-bold mb-4">Product</h3>
                <ul class="space-y-2">
                    <li><a href="#">Overview</a></li>
                    <li><a href="#">Features</a></li>
                    <li><a href="#">Tutorials</a></li>
                    <li><a href="#">Pricing</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-white font-bold mb-4">Company</h3>
                <ul class="space-y-2">
                    <li><a href="#">About us</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">News</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-white font-bold mb-4">Resources</h3>
                <ul class="space-y-2">
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Events</a></li>
                    <li><a href="#">Help center</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-white font-bold mb-4">Social</h3>
                <ul class="space-y-2">
                    <li><a href="#">Twitter</a></li>
                    <li><a href="#">LinkedIn</a></li>
                    <li><a href="#">GitHub</a></li>
                </ul>
            </div>
        </div>
        <div class="mt-10 border-t border-gray-700 pt-6 flex flex-col md:flex-row justify-between items-center">
            <p class="text-sm">&copy; {{ date('Y') }} imboni.net All rights reserved.</p>
            <p class="text-sm"><a href="https://balakajoshuh@gmail.com">developed by joshua baraka</a></p>
        </div>
    </footer>

</body>
</html>
