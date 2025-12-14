<?php

// app/Http/Controllers/Api/PostApiController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;

class PostApiController extends Controller
{
    // GET api/posts
    public function index(Request $request)
    {
        $posts = Post::with('user')
            ->orderByDesc('created_at')
            ->paginate(10);

        return PostResource::collection($posts);
    }

    // GET api/posts/{id}
    public function show($id)
    {
        $post = Post::with('user')->findOrFail($id);

        return new PostResource($post);
    }

    // POST api/posts
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|min:3',
            'body'  => 'required|string|min:10',
        ]);

        $post = $request->user()->posts()->create($data);

        return new PostResource($post);
    }
}
