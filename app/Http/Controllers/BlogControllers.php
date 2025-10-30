<?php

namespace App\Http\Controllers;

// use Illuminate\Support\Arr;
use App\Models\BlogModel;
use App\Models\User;

class BlogControllers extends Controller
{
    public function view()
    {
        $posts = BlogModel::with(['author', 'category'])->latest()->get();
        return view('blog.posts', ['title' => 'Blog', 'posts' => $posts]);
    }

    // public function show($slug)
    // {
    //     $post = BlogModels::where('slug', $slug)->firstOrFail();
    //     return view('components.blog.post', ['post' => $post]);
    // }

    public function show(BlogModel $post)
    {
        return view('blog.post', ['post' => $post]);
    }

    // public function showAuthor(User $user)
    // {
    //     return view('components.blog.post', ['author' => $user->blogs]);
    // }
}
