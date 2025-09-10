<?php

namespace App\Providers;

use App\Policies\UserPolicy;
use Illuminate\Support\ServiceProvider;
use App\Models\User;
use App\Models\Comment;
use App\Models\Category;
use App\Models\Post;
use App\Policies\CommentPolicy;
use App\Policies\CategoryPolicy;
use App\Policies\PostPolicy;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Define Gates
        Gate::define('access-admin', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('access-editor', function (User $user) {
            return $user->role === 'editor';
        });

        Gate::define('access-user', function (User $user) {
            return $user->role === 'user';
        });

        // Register Policies
        $this->registerPolicies();
    }

    protected function registerPolicies()
    {
        $policies = [
            Comment::class => CommentPolicy::class,
            Category::class => CategoryPolicy::class,
            Post::class => PostPolicy::class,
            User::class => UserPolicy::class,
        ];

        foreach ($policies as $model => $policy) {
            Gate::policy($model, $policy);
        }
    }
}