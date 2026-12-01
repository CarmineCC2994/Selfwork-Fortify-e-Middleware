<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function post_create()
    {
        return view('posts.create');
    }

    public function post_save(PostRequest $request)
    {
        Post::create([
            'title' => $request->title,
            'author' => $request->author,
            'content' => $request->content,
            'img' => $request->file('img') ? $request->file('img')->store('images', 'public') : '/media/default.jpg',
        ]);

        return redirect(route('homepage'));
    }

    public function posts_index()
    {
        $posts = Post::all();

        return view('posts.posts_index', compact('posts'));
    }
}