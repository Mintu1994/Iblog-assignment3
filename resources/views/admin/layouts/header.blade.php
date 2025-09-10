<!-- Header -->
<header class="bg-white shadow-sm">
    <!-- Mobile sidebar toggle button -->
    <div class="md:hidden fixed top-4 left-4 z-50">
        <button onclick="toggleSidebar()" class="bg-white p-2 rounded-md shadow">
            <i class="fas fa-bars"></i>
        </button>
    </div>
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
        <h2 class="text-xl font-semibold text-gray-800">Dashboard</h2>

        <div class="flex items-center space-x-4">
            <button class="relative p-1 text-gray-500 hover:text-gray-700">
                <i class="fas fa-bell text-lg"></i>
                <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
            </button>




          <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
     
                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>


        </div>
        
    </div>
    
</header>