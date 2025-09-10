@extends('partials.index')

@section('title', 'Blog Item')

@section('content')
    <!-- Hero Section -->
    <section class="bg-white py-16">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Latest Articles</h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">Discover insightful articles on technology, business, lifestyle, and more from our community of writers.</p>
        </div>
    </section>

    <!-- Filters and Search -->
    <section class="bg-gray-50 py-6">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="relative">
                    <input type="text" placeholder="Search articles..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 w-full md:w-64">
                    <i class="fas fa-search absolute left-3 top-2.5 text-gray-400"></i>
                </div>
                
                <div class="flex flex-wrap gap-2">
                    <button class="px-3 py-1 bg-gray-200 text-gray-700 rounded-md text-sm hover:bg-gray-300">All</button>
                    <button class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-md text-sm hover:bg-indigo-200">Technology</button>
                    <button class="px-3 py-1 bg-green-100 text-green-700 rounded-md text-sm hover:bg-green-200">Lifestyle</button>
                    <button class="px-3 py-1 bg-purple-100 text-purple-700 rounded-md text-sm hover:bg-purple-200">Business</button>
                    <button class="px-3 py-1 bg-red-100 text-red-700 rounded-md text-sm hover:bg-red-200">Health</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog Posts -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white p-6 rounded-lg shadow-md sticky top-24">
                        <h3 class="text-lg font-semibold mb-4">Popular Categories</h3>
                        <ul class="space-y-3">
                            <li>
                                <a href="#" class="flex justify-between items-center text-gray-700 hover:text-indigo-600">
                                    <span>Technology</span>
                                    <span class="text-sm text-gray-500">245</span>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="flex justify-between items-center text-gray-700 hover:text-indigo-600">
                                    <span>Business</span>
                                    <span class="text-sm text-gray-500">156</span>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="flex justify-between items-center text-gray-700 hover:text-indigo-600">
                                    <span>Lifestyle</span>
                                    <span class="text-sm text-gray-500">189</span>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="flex justify-between items-center text-gray-700 hover:text-indigo-600">
                                    <span>Health & Wellness</span>
                                    <span class="text-sm text-gray-500">132</span>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="flex justify-between items-center text-gray-700 hover:text-indigo-600">
                                    <span>Travel</span>
                                    <span class="text-sm text-gray-500">89</span>
                                </a>
                            </li>
                        </ul>
                        
                        <div class="mt-8">
                            <h3 class="text-lg font-semibold mb-4">Popular Posts</h3>
                            <div class="space-y-4">
                                <div class="flex">
                                    <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643" alt="Post" class="w-16 h-16 object-cover rounded">
                                    <div class="ml-3">
                                        <h4 class="text-sm font-medium text-gray-800 line-clamp-2">The Future of Web Development in 2023</h4>
                                        <p class="text-xs text-gray-500 mt-1">May 15, 2023</p>
                                    </div>
                                </div>
                                
                                <div class="flex">
                                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f" alt="Post" class="w-16 h-16 object-cover rounded">
                                    <div class="ml-3">
                                        <h4 class="text-sm font-medium text-gray-800 line-clamp-2">How to Build a Successful Startup</h4>
                                        <p class="text-xs text-gray-500 mt-1">May 10, 2023</p>
                                    </div>
                                </div>
                                
                                <div class="flex">
                                    <img src="https://images.unsplash.com/photo-1505118380757-91f5f5632de0" alt="Post" class="w-16 h-16 object-cover rounded">
                                    <div class="ml-3">
                                        <h4 class="text-sm font-medium text-gray-800 line-clamp-2">Mindfulness Practices for Busy Professionals</h4>
                                        <p class="text-xs text-gray-500 mt-1">May 5, 2023</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Post 1 -->
                    <article class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg transition duration-300">
                        <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643" alt="Post image" class="w-full h-60 object-cover">
                        <div class="p-6">
                            <div class="flex items-center text-sm text-gray-500 mb-2">
                                <span class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded">Technology</span>
                                <span class="mx-2">•</span>
                                <span>May 15, 2023</span>
                                <span class="mx-2">•</span>
                                <span>8 min read</span>
                            </div>
                            <h3 class="text-2xl font-semibold mb-3 hover:text-indigo-600 cursor-pointer">The Future of Web Development in 2023</h3>
                            <p class="text-gray-600 mb-4">Explore the latest trends shaping the web development landscape this year, from AI integration to new frameworks that are revolutionizing how we build websites and applications.</p>
                            
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Author" class="w-8 h-8 rounded-full object-cover">
                                    <span class="ml-2 text-sm font-medium text-gray-700">Sarah Johnson</span>
                                </div>
                                
                                <div class="flex items-center space-x-4 text-sm text-gray-500">
                                    <button class="flex items-center hover:text-indigo-600">
                                        <i class="far fa-heart mr-1"></i>
                                        <span>24</span>
                                    </button>
                                    <button class="flex items-center hover:text-indigo-600">
                                        <i class="far fa-comment mr-1"></i>
                                        <span>18</span>
                                    </button>
                                    <button class="flex items-center hover:text-indigo-600">
                                        <i class="far fa-bookmark"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </article>
                    
                    <!-- Post 2 -->
                    <article class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg transition duration-300">
                        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f" alt="Post image" class="w-full h-60 object-cover">
                        <div class="p-6">
                            <div class="flex items-center text-sm text-gray-500 mb-2">
                                <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded">Business</span>
                                <span class="mx-2">•</span>
                                <span>May 10, 2023</span>
                                <span class="mx-2">•</span>
                                <span>12 min read</span>
                            </div>
                            <h3 class="text-2xl font-semibold mb-3 hover:text-indigo-600 cursor-pointer">How to Build a Successful Startup</h3>
                            <p class="text-gray-600 mb-4">Learn the key strategies successful entrepreneurs use to launch and grow their startups in competitive markets, from finding product-market fit to securing funding.</p>
                            
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <img src="https://randomuser.me/api/portraits/men/22.jpg" alt="Author" class="w-8 h-8 rounded-full object-cover">
                                    <span class="ml-2 text-sm font-medium text-gray-700">Mike Chen</span>
                                </div>
                                
                                <div class="flex items-center space-x-4 text-sm text-gray-500">
                                    <button class="flex items-center hover:text-indigo-600">
                                        <i class="far fa-heart mr-1"></i>
                                        <span>42</span>
                                    </button>
                                    <button class="flex items-center hover:text-indigo-600">
                                        <i class="far fa-comment mr-1"></i>
                                        <span>31</span>
                                    </button>
                                    <button class="flex items-center hover:text-indigo-600">
                                        <i class="far fa-bookmark"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </article>
                    
                    <!-- Post 3 -->
                    <article class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg transition duration-300">
                        <img src="https://images.unsplash.com/photo-1505118380757-91f5f5632de0" alt="Post image" class="w-full h-60 object-cover">
                        <div class="p-6">
                            <div class="flex items-center text-sm text-gray-500 mb-2">
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded">Lifestyle</span>
                                <span class="mx-2">•</span>
                                <span>May 5, 2023</span>
                                <span class="mx-2">•</span>
                                <span>6 min read</span>
                            </div>
                            <h3 class="text-2xl font-semibold mb-3 hover:text-indigo-600 cursor-pointer">Mindfulness Practices for Busy Professionals</h3>
                            <p class="text-gray-600 mb-4">Discover simple mindfulness techniques that can be integrated into your daily routine to reduce stress, improve focus, and enhance overall well-being.</p>
                            
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="Author" class="w-8 h-8 rounded-full object-cover">
                                    <span class="ml-2 text-sm font-medium text-gray-700">Lisa Rodriguez</span>
                                </div>
                                
                                <div class="flex items-center space-x-4 text-sm text-gray-500">
                                    <button class="flex items-center hover:text-indigo-600">
                                        <i class="far fa-heart mr-1"></i>
                                        <span>35</span>
                                    </button>
                                    <button class="flex items-center hover:text-indigo-600">
                                        <i class="far fa-comment mr-1"></i>
                                        <span>22</span>
                                    </button>
                                    <button class="flex items-center hover:text-indigo-600">
                                        <i class="far fa-bookmark"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </article>
                    
                    <!-- Post 4 -->
                    <article class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg transition duration-300">
                        <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173" alt="Post image" class="w-full h-60 object-cover">
                        <div class="p-6">
                            <div class="flex items-center text-sm text-gray-500 mb-2">
                                <span class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded">Technology</span>
                                <span class="mx-2">•</span>
                                <span>April 28, 2023</span>
                                <span class="mx-2">•</span>
                                <span>10 min read</span>
                            </div>
                            <h3 class="text-2xl font-semibold mb-3 hover:text-indigo-600 cursor-pointer">Remote Work Best Practices</h3>
                            <p class="text-gray-600 mb-4">With the rise of remote work, discover the best practices for staying productive, maintaining work-life balance, and collaborating effectively with distributed teams.</p>
                            
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <img src="https://randomuser.me/api/portraits/men/33.jpg" alt="Author" class="w-8 h-8 rounded-full object-cover">
                                    <span class="ml-2 text-sm font-medium text-gray-700">Alex Thompson</span>
                                </div>
                                
                                <div class="flex items-center space-x-4 text-sm text-gray-500">
                                    <button class="flex items-center hover:text-indigo-600">
                                        <i class="far fa-heart mr-1"></i>
                                        <span>28</span>
                                    </button>
                                    <button class="flex items-center hover:text-indigo-600">
                                        <i class="far fa-comment mr-1"></i>
                                        <span>15</span>
                                    </button>
                                    <button class="flex items-center hover:text-indigo-600">
                                        <i class="far fa-bookmark"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
            
            <!-- Pagination -->
            <div class="mt-12 flex justify-center">
                <nav class="inline-flex rounded-md shadow">
                    <a href="#" class="px-4 py-2 rounded-l-md bg-white border border-gray-300 text-sm font-medium text-gray-500 hover:bg-gray-50">
                        Previous
                    </a>
                    <a href="#" class="px-4 py-2 border-t border-b border-gray-300 bg-indigo-50 text-sm font-medium text-indigo-600">
                        1
                    </a>
                    <a href="#" class="px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                        2
                    </a>
                    <a href="#" class="px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                        3
                    </a>
                    <a href="#" class="px-4 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                        Next
                    </a>
                </nav>
            </div>
        </div>
    </section>
@endsection
