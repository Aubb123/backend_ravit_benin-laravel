<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use Illuminate\Http\Request;

class DepositController extends Controller
{
    public function backend_deposits_index()
    {
        // Code pour afficher la liste des dépôts
        $deposits = Deposit::all();
        return view('backend/pages/deposits/index', compact('deposits'));
    }

    public function backend_deposits_show($token)
    {

        return redirect()->back();

        // Code pour afficher un dépôt spécifique
        $deposit = Deposit::where('token', $token)->firstOrFail();
        return view('backend/pages/deposits/show', compact('deposit'));
    }
}
