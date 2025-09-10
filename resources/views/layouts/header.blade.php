<header class="bg-white shadow-lg sticky top-0 z-50">
<nav>
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-indigo-600">
                        <img src="{{ asset('assets/images/iblog.png') }}" alt="logo" class="w-12 h-12">
                    </a>
                </div>
                
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-indigo-600 transition duration-300">Home</a>
                    <a href="{{ route('front.blog') }}" class="text-gray-700 hover:text-indigo-600 transition duration-300">Blog</a>
                    <a href="#" class="text-gray-700 hover:text-indigo-600 transition duration-300">About</a>
                    <a href="#" class="text-gray-700 hover:text-indigo-600 transition duration-300">Contact</a>
                </div>

                
                @if (Route::has('login'))
                  <div class="flex items-center space-x-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-gray-700 hover:text-indigo-600 transition duration-300">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-indigo-600 transition duration-300">Login</a>
                        <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition duration-300">Register</a>
                    @endauth
                  </div>

                @endif

            </div>
        </div>
    </nav>
</header>