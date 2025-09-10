 <aside id="sidebar" class="w-64 bg-white h-screen fixed md:relative transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-40 shadow-md">

            <div class="p-6">
                <div class="flex items-center mb-8">
                    <div class="w-12 h-12 bg-gray-800/20 rounded-lg flex items-center justify-center">
                       <img src="{{ asset('assets/images/iblog.png') }}" alt="logo" class="object-cover" />
                    </div>
                    <h1 class="text-xl font-bold ml-3 text-gray-800">Admin Panel</h1>
                </div>
                
                <nav class="space-y-2">
                    <a href="{{ route('dashboard') }}" class="{{ Request::routeIs('dashboard') ? 'flex items-center px-4 py-3 text-gray-700 bg-gray-100 rounded-lg font-medium' : 'flex items-center px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg hover:text-gray-900' }}">
                        <i class="fas fa-tachometer-alt mr-3 text-indigo-600"></i>
                        Dashboard
                    </a>
                    <a href="{{ route('admin.posts.index') }}" class="{{ Request::routeIs('admin.posts.index') ? 'flex items-center px-4 py-3 text-gray-700 bg-gray-100 rounded-lg font-medium' : 'flex items-center px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg hover:text-gray-900' }}">
                        <i class="fas fa-pen mr-3 text-indigo-600"></i>
                        Posts
                    </a>

                    @can('viewAny', App\Models\User::class)
                        <a href="{{ route('admin.users.index') }}" class="{{ Request::routeIs('admin.users.index') ? 'flex items-center px-4 py-3 text-gray-700 bg-gray-100 rounded-lg font-medium' : 'flex items-center px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg hover:text-gray-900' }}">
                            <i class="fas fa-users mr-3 text-indigo-600"></i>
                            Users
                        </a>
                    @endcan

                    <a href="{{ route('admin.comments.index') }}" class="{{ Request::routeIs('admin.comments.index') ? 'flex items-center px-4 py-3 text-gray-700 bg-gray-100 rounded-lg font-medium' : 'flex items-center px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg hover:text-gray-900' }}">
                        <i class="fas fa-comments mr-3 text-indigo-600"></i>
                        Comments
                    </a>
                    @can('create', App\Models\Category::class)
                        <a href="{{ route('admin.categories.create') }}" class="{{ Request::routeIs('admin.categories.create') ? 'flex items-center px-4 py-3 text-gray-700 bg-gray-100 rounded-lg font-medium' : 'flex items-center px-4 py-3 text-gray-600 hover:bg-gray-100 rounded-lg hover:text-gray-900' }}">
                            <i class="fas fa-cog mr-3 text-indigo-600"></i>
                            Add Category
                        </a>
                    @endcan
                </nav>
            </div>
        </aside>