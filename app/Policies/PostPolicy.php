<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function viewAny(User $user): bool
    {
        return true; // Access granted — data filtered in controller
    }

    public function view(User $user, Post $post): bool
    {
        return $user->id === $post->user_id || $user->role === 'admin';
    }

    public function create(User $user): bool
    {
        // return !is_null($user->email_verified_at);
        return true;
    }

    public function update(User $user, Post $post): bool
    {
        return $user->id === $post->user_id || $user->role === 'admin'; // Admin can edit any
    }

    public function delete(User $user, Post $post): bool
    {
        return $user->id === $post->user_id || $user->role === 'admin';
    }

    public function restore(User $user, Post $post): bool
    {
        return $user->id === $post->user_id || $user->role === 'admin';
    }

    public function forceDelete(User $user, Post $post): bool
    {
        return false;
    }

    public function publish(User $user, Post $post): bool
    {
        return $user->role === 'admin';
    }
}