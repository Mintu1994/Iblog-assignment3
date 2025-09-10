  @extends('admin.initials.index')

@section('title', 'Post create')

@section('content')
  <div class="max-w-4xl mx-auto py-6">

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">Success!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

            <!-- Blog Post Form -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-700 mb-6 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit Blog Post
                </h2>

                <form class="space-y-5" method="POST" action="{{ route('admin.posts.update', $post->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                        <input type="text" id="title" name="title" value="{{ $post->title }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                               placeholder="Enter blog post title">
                               @error('title')
                                   <div class="text-red-500 text-sm">{{ $message }}</div>
                               @enderror
                    </div>
                    
                    <div>
                    
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                        <select id="category" name="category_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select a category</option>
                            {{ $categories }}
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                 {{ $post->categories->id == $category->id ? 'selected' : '' }}>
                                    {{ ucfirst($category->name) }}
                                  
                                </option>
                            @endforeach
                        </select>
                               @error('category')
                                <div class="text-red-500 text-sm">{{ $message }}</div>
                               @enderror
                    </div>
                    
                    <div>
                        <label for="tags" class="block text-sm font-medium text-gray-700 mb-1">Tags</label>
                        <input type="text" id="tags" name="tags" value="{{ $post->tags }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                               placeholder="Enter tags separated by commas">
                               @error('tags')
                                   <div class="text-red-500 text-sm">{{ $message }}</div>
                               @enderror
                    </div>
                    
                    <div>
                        <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-1">Excerpt</label>
                        <textarea id="excerpt" name="excerpt" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Brief summary of your post">{{ $post->excerpt }}</textarea>
                                  @error('excerpt')
                                      <div class="text-red-500 text-sm">{{ $message }}</div>
                                  @enderror
                    </div>
                    
                    <div>
                        <label for="content" class="block text-sm font-medium text-gray-700 mb-1">Content</label>
                        <textarea id="content" name="content" rows="6" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Write your blog post content here...">{{ $post->content }}</textarea>
                                  @error('content')
                                      <div class="text-red-500 text-sm">{{ $message }}</div>
                                  @enderror
                    </div>
                    
                    <div>
                        <label for="featured_image" class="block text-sm font-medium text-gray-700 mb-1">Featured Image</label>
                            @if ($post->featured_image)
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $post->featured_image) }}" alt="Current Featured Image" class="w-32 h-32 object-cover rounded-md">
                            </div>
                             @endif
                        <input type="file" id="featured_image" name="featured_image" accept="image/*"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                               @error('featured_image')
                                   <div class="text-red-500 text-sm">{{ $message }}</div>
                               @enderror
                    </div>

                    
                    <div class="pt-2">
                        <button type="submit" 
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                           Save Changes
                        </button>
                    </div>
                </form>
            </div>

        </div>

    @endsection