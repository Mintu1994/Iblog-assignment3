<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;
use App\Models\Category;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PostController extends Controller
{
    use AuthorizesRequests;

    public function showingFront()
    {
        $posts = Post::latest()->take(5)->get();
        return view('front.blog', compact('posts'));
    }

    public function index()
    {
        $this->authorize('viewAny', Post::class);

        if (auth()->user()->role === 'admin') {
            $posts = Post::with('categories', 'user')->get();
            $pendingPost = Post::where('publish', false)->get();
        } else {
            $posts = Post::with('categories', 'user')
                        ->where('user_id', auth()->id())
                        ->get();
            $pendingPost = Post::where('user_id', auth()->id())
                              ->where('publish', false)
                              ->get();
        }

        return view('admin.posts.index', compact('posts', 'pendingPost'));
    }

    public function create()
    {

        $this->authorize('create', Post::class);
        $categories = Category::all();
        return view('admin.posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|integer|exists:categories,id',
            'tags' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'publish' => 'sometimes|boolean',
        ]);

        $imagePath = null;
        if ($request->hasFile('featured_image')) {
            $imagePath = $request->file('featured_image')->store('images', 'public');
        }

        $tags = $request->input('tags');
        $tags = preg_replace('/\s+/', ' ', $tags);
        $tagsArray = array_map('trim', explode(' ', $tags));
        $separatedTags = implode(',', $tagsArray);

        Post::create(array_merge($validated, [
            'featured_image' => $imagePath,
            'tags' => $separatedTags,
            'user_id' => auth()->id(),
        ]));

        return redirect()->route('admin.posts.index')->with('success', 'Post created successfully.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $post = Post::with('categories', 'user')->findOrFail($id);
        $this->authorize('update', $post); //  Fixed: pass instance, not class

        $categories = Category::all();
        return view('admin.posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $post = Post::with('user')->findOrFail($id); // eager load user for policy check
        $this->authorize('update', $post); //  authorize before update

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|integer|exists:categories,id',
            'tags' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'publish' => 'sometimes|boolean',
        ]);

        $imagePath = $post->featured_image;
        if ($request->hasFile('featured_image')) {
            if ($post->featured_image) {
                Storage::disk('public')->delete($post->featured_image);
            }
            $imagePath = $request->file('featured_image')->store('images', 'public');
        }

        $tags = $request->input('tags');
        $tags = preg_replace('/\s+/', ' ', $tags);
        $tagsArray = array_map('trim', explode(' ', $tags));
        $separatedTags = implode(',', $tagsArray);

        $post->update(array_merge($validated, [
            'featured_image' => $imagePath,
            'tags' => $separatedTags,
        ]));

        return redirect()->route('admin.posts.index')->with('success', 'Post updated successfully.');
    }

    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);
        $this->authorize('delete', $post);

        $post->delete();
        return redirect()->route('admin.posts.index')->with('success', 'Post deleted successfully.');
    }

    public function togglePublish($id)
    {
        $post = Post::findOrFail($id);
        $this->authorize('publish', $post);

        $post->publish = !$post->publish;
        $post->save();

        return redirect()->route('admin.posts.index')->with('success', 'Post publish status updated successfully.');
    }
}