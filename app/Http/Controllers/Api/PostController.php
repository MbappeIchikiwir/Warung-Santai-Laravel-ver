<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    // Ambil semua post
    public function index()
    {
        $posts = Post::all();
        return response()->json(data: [
            'message' => 'All posts retrieved successfully',
            'post'    => $posts
        ]);
    }

    // Simpan post baru
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        // Simpan data
        $post = Post::create([
            'title'       => $request->title,
            'description' => $request->description,
        ]);

        return response()->json([
            'message' => 'Post created successfully',
            'data'    => $post
        ], 201);
    }


   public function storev2(Request $request)
{
    try {
        // Validasi input
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        // Simpan data
        // $post = Post::create($validated);
        // $post = Post::create([
        //     'title'       => $request->title,
        //     'description' => $request->description,
        // ]);

        return response()->json([
            'success' => true,
            'message' => 'Post created successfully',
            'data'    => $request->all()
        ], 201);

    } catch (\Illuminate\Validation\ValidationException $e) {
        // Error validasi
        return response()->json([
            'success' => false,
            'message' => 'Validation error',
            'errors'  => $e->errors()
        ], 422);

    } catch (\Exception $e) {
        // Error server (DB error, null, bug, dll)
        return response()->json([
            'success' => false,
            'message' => 'Server error',
            'error'   => $e->getMessage(), // optional: matiin kalo gak mau bocor
        ], 500);
    }
}




    // Tampilkan detail post by id
    public function show($id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'message' => 'Post not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Post retrieved successfully',
            'data'    => $post
        ]);
    }

    // Update post by id
    public function update(Request $request, $id)
    {
        // Validasi input (boleh parsial)
        $request->validate([
            'title'       => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
        ]);

        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'message' => 'Post not found'
            ], 404);
        }

        // ✅ FIX: gunakan getFillable() agar tidak error "protected visibility"
        $post->update($request->only($post->getFillable()));

        return response()->json([
            'message' => 'Post updated successfully',
            'data'    => $post
        ]);
    }

    public function updatev2(Request $request)
    {
        // Validasi input (boleh parsial)
        $request->validate([
            'title'       => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
        ]);

        $post = Post::find($request->id);

        if (!$post) {
            return response()->json([
                'message' => 'Post not found'
            ], 404);
        }

        // ✅ FIX: gunakan getFillable() agar tidak error "protected visibility"
        $post->update($request->only($post->getFillable()));

        return response()->json([
            'message' => 'Post updated successfully',
            'data'    => $post
        ]);
    }

    // Hapus post by id
    public function destroy($id)
    {
        $post = Post::find($id);

        if (!$post) {
            return response()->json([
                'message' => 'Post not found'
            ], 404);
        }

        $post->delete();

        return response()->json([
            'message' => 'Post deleted successfully'
        ]);
    }
    public function destrov2y(Request $request)
    {
        $post = Post::find($request->id);

        if (!$post) {
            return response()->json([
                'message' => 'Post not found'
            ], 404);
        }

        $post->delete();

        return response()->json([
            'message' => 'Post deleted successfully'
        ]);
    }
}
