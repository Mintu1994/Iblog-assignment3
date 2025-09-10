<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Models\Post;
use App\Models\Comment;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/', function () {

    $posts = Post::latest()->take(5)->get();
    return view('front.home', compact('posts'));
})->name('home');


Route::get('/blog', [PostController::class, 'showingFront'])->name('front.blog');

Route::get('/post/{id}', function ($id) {

 $post = Post::with('user','comments')->find($id); 
       if (!$post) {
        return redirect()->route('home')->with('error', 'Post not found.');
    }
    return view('front.post', compact('post'));

})->name('front.post');



Route::get('/dashboard', function () {
    // return view('dashboard');
    $posts = Post::all();
    $comments = Comment::all();
    $users = User::all();
    $postComments = Post::withCount('comments')->get();
    $userCommentsCount = Comment::where('user_id', Auth::id())->count();
    return view('admin.dashboard', compact('posts', 'comments', 'users', 'userCommentsCount','postComments'));
})->middleware(['auth', 'verified'])->name('dashboard');


// post,setting,comment
Route::middleware('auth')->group(function () {

    Route::get('/admin/posts', [PostController::class, 'index'])->name('admin.posts.index');

    Route::get('/admin/posts/create',[PostController::class, 'create'])->name('admin.posts.create');
    Route::post('/admin/posts/create',[PostController::class, 'store'])->name('admin.posts.store');
    Route::get('/admin/posts/edit/{id}', [PostController::class, 'edit'])->name('admin.posts.edit');
    Route::put('/admin/posts/edit/{id}', [PostController::class, 'update'])->name('admin.posts.update');
    Route::post('/admin/posts/publish/{id}', [PostController::class, 'togglePublish'])->name('admin.posts.togglePublish');
    Route::delete('/admin/posts/delete/{id}', [PostController::class, 'destroy'])->name('admin.posts.delete');


    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/create',[UserController::class,'create'])->name('admin.users.create');
    Route::post('/admin/users/create',[UserController::class,'store'])->name('admin.users.store');



    Route::get('/admin/comments',[CommentController::class,'index'])->name('admin.comments.index');
    Route::post('/admin/comments',[CommentController::class,'store'])->name('admin.comments.store');

    //comment approve reject
    Route::post('/admin/comments/approve/{id}', [CommentController::class, 'approve'])->name('admin.comments.approve');
    Route::post('/admin/comments/reject/{id}', [CommentController::class, 'reject'])->name('admin.comments.reject');



    Route::get('/admin/add-category', [CategoryController::class, 'index'])->name('admin.categories.create');
    Route::post('/admin/add-category', [CategoryController::class, 'store'])->name('admin.categories.store');

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
