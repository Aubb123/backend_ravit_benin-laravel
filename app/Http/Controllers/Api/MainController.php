<?php

namespace App\Http\Controllers\Api;

use App\Models\Blog;
use App\Models\Pack;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MainController extends Controller
{
    public function frontend_mains_index()
    {
        try {
            $categories = Category::take(4)->get();
            $packs = Pack::take(4)->get();
            // $packs = Pack::with('products')->take(4)->get();
            $blogs = Blog::take(4)->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'categories' => $categories,
                    'packs' => $packs,
                    'blogs' => $blogs,
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Échec lors de la récupération des catégories, packs et blogs',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
