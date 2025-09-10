<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CommentController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
public function index()
{
    $user = auth()->user();

    $this->authorize('viewAny', Comment::class);

    if ($user->role === 'admin') {
   
        $comments = Comment::with('user', 'post')->get();
    }
    else {
  
        $comments = Comment::with('user', 'post')->where('user_id', $user->id)->get();
    }

    return view('admin.comments.index', compact('comments'));
}


    public function approve($id){
        $comment = Comment::findOrFail($id);
        $comment->status = 'approved';
        $comment->save();

        return redirect()->route('admin.comments.index')->with('success', 'Comment approved successfully.');
    }

        public function reject($id){
        $comment = Comment::findOrFail($id);
        $comment->status = 'rejected';
        $comment->save();

        return redirect()->route('admin.comments.index')->with('success', 'Comment rejected successfully.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $validated = $request->validate([
        'content' => 'required|string|max:500',
        'post_id' => 'required|exists:posts,id', 
    ]);

    Comment::create([
        'content' => $validated['content'],
        'user_id' => auth()->id(),
        'post_id' => $validated['post_id'],
    ]);

        return redirect()->route('front.post', $request->post_id)->with('success', 'Comment created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
