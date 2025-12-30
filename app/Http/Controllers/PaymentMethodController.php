<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;

class PaymentMethodController extends Controller
{
    // Function backend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function backend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function backend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function backend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function backend ///////////////////////////////
    public function backend_payment_methods_index(): View
    {
        $payment_methods = PaymentMethod::get();
        return view('backend/pages/payment_methods/index', compact('payment_methods'));
    }

    public function backend_payment_methods_show($token): View
    {
        $payment_method = PaymentMethod::where('token', $token)->firstOrFail();

        return view('backend/pages/payment_methods/show', compact('payment_method'));
    }

    public function backend_payment_methods_edit($token): View
    {
        $payment_method = PaymentMethod::where('token', $token)->firstOrFail();

        return view('backend/pages/payment_methods/edit', compact('payment_method'));
    }

    public function backend_payment_methods_update(Request $request, $token): RedirectResponse
    {  
        $payment_method = PaymentMethod::where('token', $token)->firstOrFail();

        $validatedData = $request->validate([
            // 'name' => ['required', 'string', 'max:100', 'unique:payment_methods,name,' . $payment_method->id],
            'description' => ['required', 'string'],
            'is_active' => ['required', 'in:0,1'],
        ]);
        
        // Traitement "is_active"
        if($validatedData['is_active'] == 0){
            $is_active = false;
        }
        if($validatedData['is_active'] == 1){
            $is_active = true;
        }

        PaymentMethod::where('id', $payment_method->id)->where('token', $token)->update([
            // 'name' => $validatedData['name'],
            'description' => $validatedData['description'],
            'is_active' => $is_active, 
            'updated_at' => getDateTime(), 
        ]);

        return redirect()->route('backend.payment_methods.show', $payment_method->token)->with('success', 'Méthode de paiement mise à jour avec succès.');
    }

    public function backend_payment_methods_destroy($token): RedirectResponse
    {
        // Rechercher la méthode de paiement à supprimer en utilisant le token
        $payment_method = PaymentMethod::where('token', $token)->first();

        if($payment_method->is_active == true){
            return redirect()->back()->with('error', "Veuillez rendre inactif cette méthode de paiement, avant de procéder à sa suppression.");
        }

        if($payment_method->is_active == false){
                return redirect()->back()->with('warning', "Veuillez laisser inactif cette méthode de paiement en lieu et place de le supprimer");

                // destroy_function($payment_method, 'Méthode de paiement');

                return redirect()->route('backend.payment_methods.index')->with('success', "Méthode de paiement supprimer avec succès");
        }
        
    }

    // ...

    public function backend_payment_methods_transactions($token): View
    {
        $payment_method = PaymentMethod::where('token', $token)->firstOrFail();
        $transactions = $payment_method->transactions;

        return view('backend/pages/payment_methods/others/transactions', compact('payment_method', 'transactions'));
    }
}
