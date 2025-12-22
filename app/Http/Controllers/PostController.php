<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // GET semua post
    public function index()
    {
        return response()->json(Post::all());
    }

    // CREATE post
    public function store(Request $request)
    {
        $post = Post::create([
            'title' => $request->title,
            'content' => $request->content
        ]);

        return response()->json([
            'message' => 'Post berhasil dibuat',
            'data' => $post
        ], 201);
    }

    // GET satu post
    public function show($id)
    {
        return response()->json(Post::findOrFail($id));
    }

    // UPDATE post
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        $post->update($request->all());

        return response()->json([
            'message' => 'Post berhasil diupdate',
            'data' => $post
        ]);
    }

    // DELETE post
    public function destroy($id)
    {
        Post::destroy($id);

        return response()->json([
            'message' => 'Post berhasil dihapus'
        ]);
    }
}
