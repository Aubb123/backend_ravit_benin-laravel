<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    // Function backend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function backend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function backend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function backend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function backend ///////////////////////////////
    public function backend_orders_index(): View
    {
        $orders = Order::get();
        return view('backend/pages/orders/index', compact('orders'));
    }

    public function backend_orders_show($token): View
    {
        $order = Order::where('token', $token)->firstOrFail();

        return view('backend/pages/orders/show', compact('order'));
    }

    public function backend_orders_destroy($token): RedirectResponse
    {
        // Aucune annulation possible
    }

    // ...

    public function backend_orders_transactions($token): View
    {
        $order = Order::where('token', $token)->firstOrFail();
        $transactions = $order->transactions;

        return view('backend/pages/orders/others/transactions', compact('order', 'transactions'));
    }
    
    public function backend_orders_orderDeliveries($token): View
    {
        $order = Order::where('token', $token)->firstOrFail();
        $orderDeliveries = $order->orderDeliveries;

        return view('backend/pages/orders/others/orderDeliveries', compact('order', 'orderDeliveries'));
    }

    public function backend_orders_orderCanceleds($token): View
    {
        $order = Order::where('token', $token)->firstOrFail();
        $orderCanceleds = $order->orderCanceled;

        return view('backend/pages/orders/others/orderCanceleds', compact('order', 'orderCanceleds'));
    }

    public function backend_orders_incomes($token): View
    {
        $order = Order::where('token', $token)->firstOrFail();
        $incomes = $order->incomes;

        return view('backend/pages/orders/others/incomes', compact('order', 'incomes'));
    }

}
