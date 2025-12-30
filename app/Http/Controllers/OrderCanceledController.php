<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrderCanceled;

class OrderCanceledController extends Controller
{
    public function backend_orderCanceleds_show($id)
    {   
        // Trouver l'annulation de commande par son id
        $orderCanceled = OrderCanceled::where('id', $id)->firstOrFail();

        return view('backend/pages/orderCanceleds/show', compact('orderCanceled'));
    }
}
