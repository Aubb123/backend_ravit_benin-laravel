<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // Function backend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function backend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function backend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function backend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function backend ///////////////////////////////
    public function backend_transactions_index(): View
    {
        $transactions = Transaction::get();
        return view('backend/pages/transactions/index', compact('transactions'));
    }

    public function backend_transactions_show($token): View
    {
        $transaction = Transaction::where('token', $token)->firstOrFail();

        return view('backend/pages/transactions/show', compact('transaction'));
    }

    public function backend_transactions_edit($token): View
    {
        $transaction = Transaction::where('token', $token)->firstOrFail();

        return view('backend/pages/transactions/edit', compact('transaction'));
    }

    public function backend_transactions_update(Request $request, $token): RedirectResponse
    {  
        $transaction = Transaction::where('token', $token)->firstOrFail();

        $validatedData = $request->validate([
            'etat' => ['required', 'in:0,1'],
        ]);
        
        // Traitement "etat"
        if($validatedData['etat'] == 0){
            $etat = false;
        }
        if($validatedData['etat'] == 1){
            $etat = true;
        }

        Transaction::where('id', $transaction->id)->where('token', $token)->update([
            'etat' => $etat, 
            'updated_at' => getDateTime(), 
        ]);

        if($transaction->etat == true && $etat = false){
            // Dépôt
            dd('type_transaction');
        }

        return redirect()->route('backend.transactions.show', $transaction->token)->with('success', 'Transaction mise à jour avec succès.');
    }

    public function backend_transactions_destroy($token): RedirectResponse
    {
        // Rechercher la Transaction à supprimer en utilisant son token
        $transaction = Transaction::where('token', $token)->first();

        if($transaction->etat == true){
            return redirect()->back()->with('error', "Veuillez mettre à 'Échecs' l'état de cette transaction, avant de procéder à sa suppression.");
        }

        if($transaction->etat == false){
                return redirect()->back()->with('warning', "Veuillez laisser à 'Échecs' l'état cette transaction en lieu et place de le supprimer");
        }
        
    }
}
