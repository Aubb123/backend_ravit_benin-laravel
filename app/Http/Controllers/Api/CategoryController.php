<?php

namespace App\Http\Controllers\Api;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    public function frontend_categories_show($id)
    {
        try {

            $categorie = Category::where('id', $id)->firstOrFail();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'categorie' => $categorie,
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Échec lors de la récupération du categorie',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
