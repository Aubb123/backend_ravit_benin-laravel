<?php

namespace App\Http\Controllers\Api;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OrderController extends Controller
{
    public function frontend_orders_index()
    {
        try {
            $orders = Order::with('transactions', 'deliveries', 'user', 'pack')->take(2)->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'orders' => $orders,
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Échec lors de la récupération des commandes',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
