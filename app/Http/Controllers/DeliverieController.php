<?php

namespace App\Http\Controllers;

use App\Models\Deliverie;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class DeliverieController extends Controller
{
    // Function backend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function backend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function backend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function backend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function backend ///////////////////////////////
    public function backend_deliveries_index(): View
    {
        $deliveries = Deliverie::get();
        return view('backend/pages/deliveries/index', compact('deliveries'));
    }

    public function backend_deliveries_show($token): View
    {
        $deliverie = Deliverie::where('token', $token)->firstOrFail();
        $deliveryConfirmations = $deliverie->deliveryConfirmations;

        return view('backend/pages/deliveries/show', compact('deliverie', 'deliveryConfirmations'));
    }

    public function backend_deliveries_edit($token): View
    {
        $deliverie = Deliverie::where('token', $token)->firstOrFail();

        return view('backend/pages/deliveries/edit', compact('deliverie'));
    }

    public function backend_deliveries_update(Request $request, $token): RedirectResponse
    {
        $deliverie = Deliverie::where('token', $token)->firstOrFail();

        $validatedData = $request->validate([
            'status' => ['required', 'in:pending,in_progress,delivered,failed'],
        ]);

        if($deliverie->status == 'failed'){
            return redirect()->back()->with('info', "Cette livraison a échoué, aucune autre action n'est possible sur cette livraison");
        }

        if($deliverie->status == 'delivered'){
            return redirect()->back()->with('warning', "Cette livraison a été éffectué avec succès, aucune autre action n'est possible sur cette livraison");
        }
        
        // Mise à jour
        if($validatedData['status'] == 'in_progress' || $validatedData['status'] == 'failed'){
            Deliverie::where('id', $deliverie->id)->where('token', $token)->update([
                'status' => $validatedData['status'], 
                'updated_at' => getDateTime(), 
            ]);   

            return redirect()->route('backend.deliveries.show', $deliverie->token)->with('success', 'Livraison mise à jour avec succès.');
        }

        return redirect()->back();
    }

    public function backend_deliveries_destroy($token): RedirectResponse
    {
        // Rechercher la Livraison à supprimer en utilisant le token
        $deliverie = Deliverie::where('token', $token)->first();

        if($deliverie->status == 'failed'){
            return redirect()->back()->with('info', "Cette livraison a échoué, aucune autre action n'est possible sur cette livraison");
        }

        if($deliverie->status == 'delivered'){
            return redirect()->back()->with('warning', "Cette livraison a été éffectué avec succès, aucune autre action n'est possible sur cette livraison");
        }

        return redirect()->back()->with('warning', "Veuillez changer le statut de la livraison en 'Échecs' lieu et place de le supprimer");
        
    }

    // ...

    public function backend_deliveries_confirmations($token): View
    {
        $deliverie = Deliverie::where('token', $token)->firstOrFail();
        $confirmations = $deliverie->confirmations;

        return view('backend/pages/deliveries/others/confirmations', compact('deliverie', 'confirmations'));
    }
}
