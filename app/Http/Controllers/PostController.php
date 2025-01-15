<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:update,post')->only('edit', 'editAlternative');
    }

    public function index(): View
    {
        $posts = Post::get();

        return view('posts.index', compact('posts'));
    }

    public function edit(Post $post): View
    {
        return view('posts.edit', compact('post'));
    }

    public function editAlternative(Post $post): View
    {
        return view('posts.edit-alternative', compact('post'));
    }
}
