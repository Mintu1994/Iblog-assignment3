@extends('partials.index')

@section('title', 'Home')

@section('content')
   <!-- Hero Section -->
    <section class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white">
        <div class="max-w-7xl mx-auto px-4 py-20 md:py-32">
            <div class="max-w-3xl">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">Share Your Thoughts With The World</h1>
                <p class="text-xl mb-8 opacity-90">Join thousands of writers sharing their stories, ideas, and expertise on ModernBlog.</p>
                <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                    <a href="register.html" class="bg-white text-indigo-600 px-8 py-3 rounded-md font-semibold hover:bg-gray-100 transition duration-300 text-center">Get Started</a>
                    <a href="blog.html" class="border-2 border-white text-white px-8 py-3 rounded-md font-semibold hover:bg-white hover:text-indigo-600 transition duration-300 text-center">Explore Posts</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Posts -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Featured Posts</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Post 1 -->
                @foreach ($posts as $post)

                    <article class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg transition duration-300">
                    <img src="{{ asset('storage/' .$post->featured_image) }}" alt="Post image" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-2">
                            <span>{{ $post->category }}</span>
                            <span class="mx-2">•</span>
                            <span>{{ $post->created_at->format('F d, Y') }}</span>
                        </div>
                        <h3 class="text-xl font-semibold mb-3 hover:text-indigo-600 cursor-pointer">{{ $post->title }}</h3>
                        <p class="text-gray-600 mb-4">{{ Str::limit($post->content, 149, '...') }}</p>
                        <a href="{{ route('front.post', $post->id) }}" class="text-indigo-600 font-medium hover:text-indigo-800">Read more →</a>
                    </div>
                </article>

                @endforeach
{{-- 
                <article class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg transition duration-300">
                    <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643" alt="Post image" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-2">
                            <span>Technology</span>
                            <span class="mx-2">•</span>
                            <span>May 15, 2023</span>
                        </div>
                        <h3 class="text-xl font-semibold mb-3 hover:text-indigo-600 cursor-pointer">The Future of Web Development in 2023</h3>
                        <p class="text-gray-600 mb-4">Explore the latest trends shaping the web development landscape this year, from AI integration to new frameworks.</p>
                        <a href="{{ route('front.post') }}" class="text-indigo-600 font-medium hover:text-indigo-800">Read more →</a>
                    </div>
                </article>
                
                <!-- Post 2 -->
                <article class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg transition duration-300">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f" alt="Post image" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-2">
                            <span>Business</span>
                            <span class="mx-2">•</span>
                            <span>May 10, 2023</span>
                        </div>
                        <h3 class="text-xl font-semibold mb-3 hover:text-indigo-600 cursor-pointer">How to Build a Successful Startup</h3>
                        <p class="text-gray-600 mb-4">Learn the key strategies successful entrepreneurs use to launch and grow their startups in competitive markets.</p>
                        <a href="{{ route('front.post') }}" class="text-indigo-600 font-medium hover:text-indigo-800">Read more →</a>
                    </div>
                </article>
                
                <!-- Post 3 -->
                <article class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg transition duration-300">
                    <img src="https://images.unsplash.com/photo-1505118380757-91f5f5632de0" alt="Post image" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 mb-2">
                            <span>Lifestyle</span>
                            <span class="mx-2">•</span>
                            <span>May 5, 2023</span>
                        </div>
                        <h3 class="text-xl font-semibold mb-3 hover:text-indigo-600 cursor-pointer">Mindfulness Practices for Busy Professionals</h3>
                        <p class="text-gray-600 mb-4">Discover simple mindfulness techniques that can be integrated into your daily routine to reduce stress and improve focus.</p>
                        <a href="{{ route('front.post') }}" class="text-indigo-600 font-medium hover:text-indigo-800">Read more →</a>
                    </div>
                </article> --}}
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="py-16 bg-gray-100">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Explore Categories</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-lg text-center hover:shadow-md transition duration-300">
                    <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-laptop-code text-indigo-600"></i>
                    </div>
                    <h3 class="font-semibold">Technology</h3>
                    <p class="text-sm text-gray-500 mt-1">245 posts</p>
                </div>
                
                <div class="bg-white p-6 rounded-lg text-center hover:shadow-md transition duration-300">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-leaf text-green-600"></i>
                    </div>
                    <h3 class="font-semibold">Lifestyle</h3>
                    <p class="text-sm text-gray-500 mt-1">189 posts</p>
                </div>
                
                <div class="bg-white p-6 rounded-lg text-center hover:shadow-md transition duration-300">
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chart-line text-purple-600"></i>
                    </div>
                    <h3 class="font-semibold">Business</h3>
                    <p class="text-sm text-gray-500 mt-1">156 posts</p>
                </div>
                
                <div class="bg-white p-6 rounded-lg text-center hover:shadow-md transition duration-300">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-heart text-red-600"></i>
                    </div>
                    <h3 class="font-semibold">Health</h3>
                    <p class="text-sm text-gray-500 mt-1">132 posts</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="py-16">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4">Subscribe to Our Newsletter</h2>
            <p class="text-gray-600 mb-8">Get the latest posts delivered straight to your inbox.</p>
            
            <form class="flex flex-col sm:flex-row max-w-lg mx-auto">
                <input type="email" placeholder="Your email address" class="flex-grow px-4 py-3 rounded-l-md border focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-r-md hover:bg-indigo-700 transition duration-300">Subscribe</button>
            </form>
        </div>
    </section>
@endsection
