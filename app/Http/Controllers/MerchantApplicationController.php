<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\MerchantApplication;
use Illuminate\Http\RedirectResponse;

class MerchantApplicationController extends Controller
{
    
    // Function backend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function backend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function backend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function backend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function backend ///////////////////////////////
    public function backend_become_merchant_index()
    {
        $merchantApplications = MerchantApplication::get();
        return view('backend/pages/merchants/index', compact('merchantApplications'));
    }

    public function backend_become_merchant_show($token)
    {
        $merchantApplication = MerchantApplication::where('token', $token)->firstOrFail();
        return view('backend/pages/merchants/show', compact('merchantApplication'));
    }

    // Update marchant application
    public function backend_become_merchant_update(Request $request, $token): View|RedirectResponse
    {
        $merchant = MerchantApplication::where('token', $token)->firstOrFail();

        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'admin_notes' => 'nullable|string|max:5000',
            'rejection_reason' => 'nullable|string|max:5000',
        ]);

        $merchant->status = $request->input('status');
        $merchant->admin_notes = $request->input('admin_notes');
        $merchant->rejection_reason = $request->input('rejection_reason');
        $merchant->updated_at = getDateTime();
        $merchant->save();

        return redirect()->route('backend.become.merchant.show', ['token' => $token])->with('success', 'La demande de commerçant a été mise à jour avec succès.');
    }

    public function backend_become_merchant_destroy($token)
    {
        // Suppression possible

        $merchant = MerchantApplication::where('token', $token)->firstOrFail();
        
        if($merchant->products()->count() > 0){
            foreach($merchant->products as $product){
                //Suppression des produits liés
                destroy_function($product, 'Produit');
            }
        }

        //Suppression
        destroy_function($merchant, 'Marchant');

        return redirect()->route('backend_become_merchant_index')->with('success', 'La demande de commerçant a été supprimée avec succès.');

    }

    

    
    // Function mobile ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function mobile ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function mobile ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function mobile ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function mobile ///////////////////////////////
    public function mobile_become_merchant_index()
    {
        // // Code pour afficher la liste des demandes de commerçants
        // $demands = MerchantApplication::all();
        // return view('mobile.merchant_applications.index', compact('demands'));
    }

    public function mobile_become_merchant_show($token)
    {
        // // Code pour afficher les détails d'une demande spécifique
        // $demand = MerchantApplication::where('token', $token)->firstOrFail();
        // return view('mobile.merchant_applications.show', compact('demand'));
    }
}
