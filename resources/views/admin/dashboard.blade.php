
@extends('admin.initials.index')

@section('title', 'Dashboard')

@section('content')
  <div class="max-w-7xl mx-auto px-4 py-8">
                <!-- Stats Cards -->
                <h1>Welcome Back {{ Auth::user()->name }}</h1>

                @if (Auth::user()->role === 'admin')             
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    
                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-blue-100">
                                <i class="fas fa-pen text-blue-600"></i>
                            </div>
                           
                                
                            
                            <div class="ml-4">
                                <p class="text-gray-500 text-sm">Total Posts</p>
                                <p class="text-2xl font-semibold text-gray-800">{{ $posts->count() }}</p>
                            </div>
                            
                        </div>
                        <div class="mt-4 text-green-500 text-sm">
                            <i class="fas fa-arrow-up"></i>
                            <span class="ml-1">12% from last month</span>
                        </div>
                    </div>



                    
                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-green-100">
                                <i class="fas fa-users text-green-600"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-gray-500 text-sm">Total Users</p>
                                <p class="text-2xl font-semibold text-gray-800">{{ $users->count() }}</p>
                            </div>
                        </div>
                        <div class="mt-4 text-green-500 text-sm">
                            <i class="fas fa-arrow-up"></i>
                            <span class="ml-1">8% from last month</span>
                        </div>
                    </div>
                    
                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-yellow-100">
                                <i class="fas fa-comments text-yellow-600"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-gray-500 text-sm">Comments</p>
                                <p class="text-2xl font-semibold text-gray-800">{{ $comments->count() }}</p>
                            </div>
                        </div>
                        <div class="mt-4 text-red-500 text-sm">
                            <i class="fas fa-arrow-down"></i>
                            <span class="ml-1">3% from last month</span>
                        </div>
                    </div>
                </div>
                @else
       <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    
                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-blue-100">
                                <i class="fas fa-pen text-blue-600"></i>
                            </div>
                           
                                
                            
                            <div class="ml-4">
                                <p class="text-gray-500 text-sm">My Posts</p>
                                <p class="text-2xl font-semibold text-gray-800">{{ $posts->where('user_id', Auth::id())->count() }}</p>
                            </div>
                            
                        </div>
                        <div class="mt-4 text-green-500 text-sm">
                            <i class="fas fa-arrow-up"></i>
                            <span class="ml-1">12% from last month</span>
                        </div>
                    </div>
                    
                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-yellow-100">
                                <i class="fas fa-comments text-yellow-600"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-gray-500 text-sm">My Comments</p>
                                <p class="text-2xl font-semibold text-gray-800">{{ $userCommentsCount }}</p>
                            </div>
                        </div>
                        <div class="mt-4 text-red-500 text-sm">
                            <i class="fas fa-arrow-down"></i>
                            <span class="ml-1">3% from last month</span>
                        </div>
                    </div>

                        <div class="bg-white p-6 rounded-lg shadow">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-yellow-100">
                                <i class="fas fa-comments text-yellow-600"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-gray-500 text-sm">Total Post Comments</p>
                                <p class="text-2xl font-semibold text-gray-800">{{ $postComments->count() }}</p>
                            </div>
                        </div>
                        <div class="mt-4 text-red-500 text-sm">
                            <i class="fas fa-arrow-down"></i>
                            <span class="ml-1">3% from last month</span>
                        </div>
                    </div>
                </div>
                @endif
           

                <!-- Charts and Recent Activity -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Traffic Chart -->
                    <div class="bg-white p-6 rounded-lg shadow col-span-2">
                        <h3 class="text-lg font-semibold mb-4">Traffic Overview</h3>
                        <div class="h-64 flex items-end justify-between space-x-1">
                            <!-- This would be replaced with a real chart library in production -->
                            <div class="bg-indigo-500 w-8 h-20 rounded-t"></div>
                            <div class="bg-indigo-500 w-8 h-32 rounded-t"></div>
                            <div class="bg-indigo-500 w-8 h-40 rounded-t"></div>
                            <div class="bg-indigo-500 w-8 h-28 rounded-t"></div>
                            <div class="bg-indigo-500 w-8 h-48 rounded-t"></div>
                            <div class="bg-indigo-500 w-8 h-40 rounded-t"></div>
                            <div class="bg-indigo-500 w-8 h-36 rounded-t"></div>
                            <div class="bg-indigo-500 w-8 h-44 rounded-t"></div>
                            <div class="bg-indigo-500 w-8 h-32 rounded-t"></div>
                            <div class="bg-indigo-500 w-8 h-40 rounded-t"></div>
                            <div class="bg-indigo-500 w-8 h-48 rounded-t"></div>
                            <div class="bg-indigo-500 w-8 h-36 rounded-t"></div>
                        </div>
                        <div class="flex justify-between mt-2 text-sm text-gray-500">
                            <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
                        </div>
                    </div>

                    <!-- Recent Posts -->
                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold">Recent Posts</h3>
                            <a href="posts.html" class="text-indigo-600 text-sm hover:text-indigo-800">View all</a>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="flex">
                                <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643" alt="Post" class="w-12 h-12 rounded object-cover">
                                <div class="ml-3">
                                    <h4 class="text-sm font-medium text-gray-800">Future of Web Development</h4>
                                    <p class="text-xs text-gray-500">2 hours ago</p>
                                </div>
                            </div>
                            
                            <div class="flex">
                                <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f" alt="Post" class="w-12 h-12 rounded object-cover">
                                <div class="ml-3">
                                    <h4 class="text-sm font-medium text-gray-800">Building a Successful Startup</h4>
                                    <p class="text-xs text-gray-500">1 day ago</p>
                                </div>
                            </div>
                            
                            <div class="flex">
                                <img src="https://images.unsplash.com/photo-1505118380757-91f5f5632de0" alt="Post" class="w-12 h-12 rounded object-cover">
                                <div class="ml-3">
                                    <h4 class="text-sm font-medium text-gray-800">Mindfulness for Professionals</h4>
                                    <p class="text-xs text-gray-500">2 days ago</p>
                                </div>
                            </div>
                            
                            <div class="flex">
                                <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173" alt="Post" class="w-12 h-12 rounded object-cover">
                                <div class="ml-3">
                                    <h4 class="text-sm font-medium text-gray-800">Remote Work Best Practices</h4>
                                    <p class="text-xs text-gray-500">3 days ago</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Comments and User Activity -->
                <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Recent Comments -->
                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold">Recent Comments</h3>
                            <a href="comments.html" class="text-indigo-600 text-sm hover:text-indigo-800">View all</a>
                        </div>
                        
                        <div class="space-y-4">
                            <div class="border-b pb-3">
                                <div class="flex items-center mb-1">
                                    <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="User" class="w-8 h-8 rounded-full object-cover">
                                    <div class="ml-2">
                                        <h4 class="text-sm font-medium text-gray-800">Sarah Johnson</h4>
                                        <p class="text-xs text-gray-500">on "Future of Web Development"</p>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-600 mt-1">Great insights! I particularly agree with your point about AI integration in web development.</p>
                                <div class="mt-2 flex space-x-2">
                                    <button class="text-xs text-green-600 hover:text-green-800">Approve</button>
                                    <button class="text-xs text-red-600 hover:text-red-800">Delete</button>
                                </div>
                            </div>
                            
                            <div class="border-b pb-3">
                                <div class="flex items-center mb-1">
                                    <img src="https://randomuser.me/api/portraits/men/22.jpg" alt="User" class="w-8 h-8 rounded-full object-cover">
                                    <div class="ml-2">
                                        <h4 class="text-sm font-medium text-gray-800">Mike Chen</h4>
                                        <p class="text-xs text-gray-500">on "Building a Successful Startup"</p>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-600 mt-1">Thanks for sharing these strategies. I'm currently working on my startup and found this very helpful!</p>
                                <div class="mt-2 flex space-x-2">
                                    <button class="text-xs text-green-600 hover:text-green-800">Approve</button>
                                    <button class="text-xs text-red-600 hover:text-red-800">Delete</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- User Activity -->
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-4">User Activity</h3>
                        
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-green-500 rounded-full mr-3"></div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-800">New user registration: <span class="font-medium">Alex Thompson</span></p>
                                    <p class="text-xs text-gray-500">2 hours ago</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-blue-500 rounded-full mr-3"></div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-800">New post published: <span class="font-medium">"Remote Work Best Practices"</span></p>
                                    <p class="text-xs text-gray-500">5 hours ago</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-purple-500 rounded-full mr-3"></div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-800">User updated profile: <span class="font-medium">Lisa Rodriguez</span></p>
                                    <p class="text-xs text-gray-500">1 day ago</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-yellow-500 rounded-full mr-3"></div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-800">Comment awaiting approval: <span class="font-medium">"Great article!"</span></p>
                                    <p class="text-xs text-gray-500">1 day ago</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center">
                                <div class="w-2 h-2 bg-red-500 rounded-full mr-3"></div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-800">Failed login attempt: <span class="font-medium">user@example.com</span></p>
                                    <p class="text-xs text-gray-500">2 days ago</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
@endsection