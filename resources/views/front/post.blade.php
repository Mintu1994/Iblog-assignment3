@extends('partials.index')

@section('title', 'Post')

@section('content')
      <!-- Blog Post Content -->
    <article class="max-w-4xl mx-auto px-4 py-12">
        <!-- Post Header -->
        <header class="mb-8">
            <div class="flex items-center text-sm text-gray-500 mb-4">
                <span class="bg-indigo-100 text-indigo-800 px-2 py-1 rounded">{{ $post->category }}</span>
                <span class="mx-2">•</span>
                <span>{{ $post->created_at->format('F d, Y') }}</span>
            </div>
            
            <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $post->title }}</h1>
            
            <div class="flex items-center">
                @if (empty($post->user->user_image))
                    <img src="{{ asset('assets/images/user.png') }}" alt="Author" class="w-12 h-12 rounded-full object-cover">   
                @else
                 <img src="{{ asset('storage/' .$post->user->user_image) }}" alt="Author" class="w-12 h-12 rounded-full object-cover">
                    
                @endif
               
                <div class="ml-3">
                    <h2 class="text-lg font-medium text-gray-800">{{ $post->user->name }}</h2>
                </div>
            </div>
        </header>
        
        <!-- Featured Image -->
        <div class="mb-8">
            <img src="{{ asset('storage/' .$post->featured_image) }}" alt="Web development" class="w-full h-96 object-cover rounded-lg">

        </div>
        
        <!-- Social Sharing -->
        <div class="flex items-center justify-between border-t border-b border-gray-200 py-4 mb-8">
            <div class="flex items-center space-x-4">
                <button class="flex items-center text-gray-600 hover:text-indigo-600">
                    <i class="far fa-heart mr-2"></i>
                    <span>24 likes</span>
                </button>
                <button class="flex items-center text-gray-600 hover:text-indigo-600">
                    <i class="far fa-comment mr-2"></i>
                    <span>{{ $post->comments->count() }} comments</span>
                </button>
                <button class="flex items-center text-gray-600 hover:text-indigo-600">
                    <i class="far fa-bookmark"></i>
                </button>
            </div>
            
            <div class="flex items-center space-x-3">
                <span class="text-sm text-gray-500">Share:</span>
                <a href="#" class="text-gray-400 hover:text-indigo-600"><i class="fab fa-facebook"></i></a>
                <a href="#" class="text-gray-400 hover:text-indigo-600"><i class="fab fa-twitter"></i></a>
                <a href="#" class="text-gray-400 hover:text-indigo-600"><i class="fab fa-linkedin"></i></a>
                <a href="#" class="text-gray-400 hover:text-indigo-600"><i class="fas fa-link"></i></a>
            </div>
        </div>
        
        <!-- Post Content -->
        <div class="prose prose-lg max-w-none">
            <p class="text-lg text-gray-700 mb-6">{{ $post->content }}</p>
     
        </div>

<!-- Comments Section -->
<section class="mt-16">
    <h2 class="text-2xl font-bold mb-6">Comments</h2>
    
    <!-- Error/Success Messages -->
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            {{ session('success') }}
        </div>
    @endif
    
    <!-- Comment Form -->
       @if (Auth::check())
    <div class="bg-white p-6 rounded-lg shadow mb-8">
        <h3 class="text-lg font-semibold mb-4">Join the conversation</h3>
        
     
           <form method="post" action="{{ route('admin.comments.store') }}">
            @csrf
            <input type="hidden" name="post_id" value="{{ $post->id }}">
            
            <div class="mb-4">
                <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Your comment</label>
                <textarea id="content" name="content" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Share your thoughts...">{{ old('content') }}</textarea>
            </div>
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 transition duration-300 font-medium">Post Comment</button>
            </div>
        </form>
       

    </div>
     @endif
           
            <!-- Comments List -->
            <div class="space-y-6">
                <!-- Comment 1 -->
                @foreach ($post->comments as $comment)
                @if ($comment->status === 'approved')
                    
              
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="flex">
                        @if (empty($comment->user->user_image))
                            <img src="{{ asset('assets/images/user.png') }}" alt="User" class="w-10 h-10 rounded-full object-cover">
                            @else 
                            <img src="{{ asset('storage/' .$comment->user->user_image) }}" alt="User" class="w-10 h-10 rounded-full object-cover">
                        @endif
                        <div class="ml-4">
                            <div class="flex items-center">
                                <h4 class="font-semibold text-gray-800">{{ $comment->user->name }}</h4>
                                <span class="ml-2 text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            
                        
                                <p class="text-gray-700 mt-2">{{ $comment->content }}</p>
                       
                            
                            
                        </div>
                    </div>
                </div>
                  @endif
                @endforeach

            </div>
            
            <!-- Load More Comments -->
            <div class="mt-8 text-center">
                <button class="text-indigo-600 hover:text-indigo-800 font-medium">Load 5 more comments</button>
            </div>
        </section>
    </article>
@endsection
