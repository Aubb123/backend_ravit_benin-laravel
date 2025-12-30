<?php

namespace App\Http\Controllers\Api;

use App\Models\Faq;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FaqController extends Controller
{
    public function frontend_faqs_index()
    {
        try {
            $faqs = Faq::with('user')->take(4)->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'faqs' => $faqs,
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Échec lors de la récupération des faqs',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
