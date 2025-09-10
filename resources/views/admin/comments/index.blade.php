@extends('admin.initials.index')

@section('title', 'Comments')

@section('content')
      <!-- Comments Content -->
            <div class="max-w-7xl mx-auto px-4 py-8">
                <!-- Filters -->
                <div class="bg-white p-6 rounded-lg shadow mb-6">
                    <div class="flex flex-wrap gap-2">
                        <button class="px-3 py-1 bg-gray-200 text-gray-700 rounded-md text-sm hover:bg-gray-300">All</button>
                        <button class="px-3 py-1 bg-green-100 text-green-700 rounded-md text-sm hover:bg-green-200">Approved</button>
                        <button class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-md text-sm hover:bg-yellow-200">Pending</button>
                    </div>
                </div>

                <!-- Comments List -->
                <div class="space-y-6">
                    <!-- Comment 1 - Pending Approval -->
                    @foreach ($comments as $comment)
                    <div class="bg-white p-6 rounded-lg shadow">
                        <div class="flex items-start">
                            @if (empty($comment->user->user_image))
                               <img src="{{ asset('assets/images/user.png') }}" alt="User" class="w-10 h-10 rounded-full object-cover"> 
                               @else
                               <img src="{{ asset('storage/' .$comment->user->user_image) }}" alt="User" class="w-10 h-10 rounded-full object-cover">
                            @endif
                            <div class="ml-4 flex-1">
                                <div class="flex items-center mb-1">
                                    <h4 class="text-sm font-medium text-gray-800">{{ $comment->user->name }}</h4>
                                    <span class="ml-2 text-xs text-gray-500">{{ $comment->user->email }}</span>
                                    @if ($comment->status === 'pending')
                                       <span class="ml-2 px-2 py-0.5 text-xs rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                       @else
                                       <span class="ml-2 px-2 py-0.5 text-xs rounded-full bg-green-100 text-green-800">Approved</span>
                                    @endif
                                    
                                    
                                </div>
                                <p class="text-xs text-gray-500 mb-2">on "{{ Str::limit($comment->post->title, 50, '...') }}" • {{ $comment->created_at->diffForHumans() }}</p>
                                <p class="text-gray-700 mb-3">{{ $comment->content }}</p>

                                  
                                <div class="flex space-x-2">
                                     @if (auth()->user()->id === $comment->post->user_id || auth()->user()->role === 'admin')
                                     @can('approve', $comment)

                                    @if ($comment->status === 'pending')
                                    <form method="post" action="{{ route('admin.comments.approve', $comment->id) }}">
                                    @csrf
                                    <button class="text-xs bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">Approve</button>
                                    </form>

                                    @else
                                    <form >
                                    <button class="text-xs bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">edit</button>
                                    </form>

                                    @endif
                                     @endcan
                         
                                   @can('delete', $comment)
                          
                                    @if ($comment->status === 'pending')
                                    <form method="post" action="{{ route('admin.comments.reject', $comment->id) }}">
                                    @csrf
                                    <button class="text-xs bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Reject</button>
                                    </form>

                                    @else
                                    <form>
                                    
                                    <button class="text-xs bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Delete</button>
                                    </form>

                                    @endif

                                      @endcan
                                     @endif
                                </div>
                                    
                            </div>
                        </div>
                    </div>
                    @endforeach
                    

                </div>
                
                <!-- Pagination -->
                <div class="mt-8 bg-white p-6 rounded-lg shadow flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Showing <span class="font-medium">1</span> to <span class="font-medium">5</span> of <span class="font-medium">23</span> comments
                        </p>
                    </div>
                    <div>
                        <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                            <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                <span>Previous</span>
                            </a>
                            <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-indigo-50 text-sm font-medium text-indigo-600 hover:bg-indigo-100">1</a>
                            <a href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50">2</a>
                            <a href="#" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                <span>Next</span>
                            </a>
                        </nav>
                    </div>
                </div>
            </div>

@endsection