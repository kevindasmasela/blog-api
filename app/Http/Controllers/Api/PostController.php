<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    Public function index()
    {
        $posts = Post::with('user', 'category')->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $posts,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|unique:posts',
            'body' => 'required|string',
            'status' => 'in:draft,published',
            ]);

        $post = Post::create([
            'user_id' => $request->user()->id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => str::slug($request->title),
            'body' => $request->body,
            'status' => $request->status??'draft',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Post created successfully.',
            'data' => $post->load(['user', 'category','comments.user']),
        ], 201);
    }

    public function show(Post $post)
    {
        return response()->json([
            'success' => true,
            'data' => $post->load(['user', 'category','comments.user']),
        ]);
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|unique:posts,title,' . $post->id,
            'body' => 'required|string',
            'status' => 'in:draft,published',
        ]);

        $post->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => str::slug($request->title),
            'body' => $request->body,
            'status' => $request->status??$post->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Post updated successfully.',
            'data' => $post->load(['user', 'category']),
        ]);
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Post deleted successfully.',
        ]);
    }
}
