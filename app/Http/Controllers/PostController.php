<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return PostResource::collection(Post::with('user')->paginate(2));
    }

    public function store(StorePostRequest $request)
    {
        $data = $request->validated();
        $data['author_id'] = 1;

        $post =  Post::create($data);
        return response()->json(new PostResource(($post)), 201);
    }

    public function show(Post $post)
    {
        return response()->json(new PostResource($post));
    }
    // Alternative show method
    // public function show(string $id)
    // {
    //     $post = Post::findOrFail($id);
    //     return $post;
    // }
    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'title' => 'required|string|min:2',
            'body' => ['required', 'string', 'min:2'],
        ]);
        $post->update($data);
        return response()->json(new PostResource($post));
    }
    public function destroy(Post $post)
    {
        $post->delete();
        return response()->noContent();
    }
}
