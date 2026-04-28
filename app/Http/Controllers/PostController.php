<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        return view('home',compact('posts'));
    }

    public function store(Request $request)
    {
        $fields = $request->validate([
            'title' => ['required', 'max:255'],
            'body' => ['required'],
        ]);

        Post::create($fields);

        return back()->with('ok', 'Пост успешно создан!');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return back()->with('ok', 'Пост удален!');
    }
}
