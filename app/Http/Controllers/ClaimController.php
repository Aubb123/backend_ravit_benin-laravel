<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class ClaimController extends Controller
{
    // Function backend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function backend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function backend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function backend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function backend ///////////////////////////////
    public function backend_claims_index(): View
    {
        $claims = Claim::get();
        return view('backend/pages/claims/index', compact('claims'));
    }

    public function backend_claims_show($token): View
    {
        $claim = Claim::where('token', $token)->firstOrFail();
        return view('backend/pages/claims/show',  compact('claim'));
    }

    public function backend_claims_edit($token): View
    {
        $claim = Claim::where('token', $token)->firstOrFail();

        return view('backend/pages/claims/edit', compact('claim'));
    }

    public function backend_claims_update(Request $request, $token): RedirectResponse
    {  
        $claim = Claim::where('token', $token)->firstOrFail();

        $validatedData = $request->validate([
            'status' => ['required', 'in:rejected,accepted,completed'],
            'answerBureau' => ['nullable', 'string', 'min:5'],
        ]);

        // Si la réclamation à déjà été rejeté "status"
        if($claim->status == 'rejected'){
            return redirect()->back()->with('info', "Aucune autre action n'est possible sur cette réclamation car, elle a été rejeté");
        }

        // Si la réclamation à déjà été livré "status"
        if($claim->status == 'completed'){
            return redirect()->back()->with('info', "Aucune autre modification n'est possible sur cette réclamation car, elle est déjà terminé");
        }

        Claim::where('id', $claim->id)->where('token', $token)->update([
            'status' => $validatedData['status'],
            'answerBureau' => $validatedData['answerBureau'],
            'updated_at' => getDateTime(), 
        ]);

        return redirect()->route('backend.claims.show', $claim->token)->with('success', 'Réclamation mise à jour avec succès.');
    }

    public function backend_claims_destroy($token): RedirectResponse
    {
        // Rechercher la réclamation à supprimer en utilisant le token
        $claim = Claim::where('token', $token)->first();

        // Si la réclamation à déjà été rejeté "status"
        if($claim->status == 'rejected'){
            return redirect()->back()->with('info', "Aucune autre action n'est possible sur cette réclamation car, elle a été rejeté");
        }

        // Si la réclamation à déjà été livré "status"
        if($claim->status == 'completed'){
            return redirect()->back()->with('info', "Aucune autre modification n'est possible sur cette réclamation car, elle est déjà terminé");
        }

        //Suppression
        destroy_function($claim, 'Réclamation');

        return redirect()->route('backend.claims.index')->with('success', "Réclamation supprimer avec succès");
        
    }
}
