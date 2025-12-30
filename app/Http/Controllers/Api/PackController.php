<?php

namespace App\Http\Controllers\Api;

use App\Models\Pack;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PackController extends Controller
{
    public function frontend_packs_index()
    {
        try {
            $packs = Pack::with('user', 'products')->take(2)->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'packs' => $packs,
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Échec lors de la récupération des packs',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function frontend_packs_show($id)
    {
        try {

            $pack = Pack::where('id', $id)->firstOrFail();

            return response()->json([
                'success' => true,
                'data' => [
                    'pack' => $pack,
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Échec lors de la récupération du pack',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
