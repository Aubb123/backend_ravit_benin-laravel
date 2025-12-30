<?php

namespace App\Http\Controllers\Api;

use App\Models\Blog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BlogController extends Controller
{
    public function frontend_blogs_index()
    {
        try {
            $blogs = Blog::with('user', 'categorie', 'tags')->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'blogs' => $blogs,
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Échec lors de la récupération des blogs',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function frontend_blogs_show($id)
    {
        try {
            
            $blog = Blog::where('id', $id)->firstOrFail();

            return response()->json([
                'success' => true,
                'data' => [
                    'blog' => $blog,
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Échec lors de la récupération du blog',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
