<?php

namespace App\Http\Controllers;

use App\Models\Reply;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class ReplyController extends Controller
{
    // Function backend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function backend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function backend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function backend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function backend ///////////////////////////////
    public function backend_replies_index(): View
    {
        $replies = Reply::get();
        return view('backend/pages/replies/index', compact('replies'));
    }

    public function backend_replies_show($token): View|RedirectResponse
    {
        $replie = Reply::where('token', $token)->firstOrFail();

        if($replie->comment){
            return view('backend/pages/replies/show', compact('replie'));
        }else{
            return redirect()->back()->with('info', "Référence (commentaire) de la réponse non trouvé");
        }

    }

    public function backend_replies_update(Request $request, $token): RedirectResponse
    {
        $replie = Reply::where('token', $token)->firstOrFail();

        $validatedData = $request->validate([
            'etat' => ['required','in:0,1'], // 0 = Masqué 1 = Démasqué
        ]);

        if($replie->comment){

            if ($validatedData['etat'] == 0) {
                Reply::where('token', $token)->update([  
                    'etat' => false,
                    'updated_at' => getDateTime(), 
                ]);

                return redirect()->route('backend.replies.show', $replie->token)->with('success', 'Réponse masqué avec succès.');
            } 
            
            if ($validatedData['etat'] == 1) {
                Reply::where('token', $token)->update([  
                    'etat' => true,
                    'updated_at' => getDateTime(), 
                ]);

                return redirect()->route('backend.replies.show', $replie->token)->with('success', 'Réponse démasqué avec succès.');
            }
            
        }else{
            return redirect()->back()->with('info', "Référence (commentaire) de la réponse non trouvé");
        }
    }

    public function backend_replies_destroy($token): RedirectResponse
    {
        $replie = Reply::where('token', $token)->firstOrFail();

        if($replie->etat == true){
            return redirect()->back()->with('error', "Veuillez masqué la réponse, avant de procéder à sa suppression.");
        }

        if($replie->etat == false){

            //Suppression
            destroy_function($replie, 'Réponses');

            return redirect()->route('backend.replies.index')->with('success', "Réponse supprimer avec succès");
        }

    }

    // Function community ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function community ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function community ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function community ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function community ///////////////////////////////
    public function community_replies_index(): View
    {
        $replies = Reply::get();
        return view('community/pages/replies/index', compact('replies'));
    }

    public function community_replies_show($token): View|RedirectResponse
    {
        $replie = Reply::where('token', $token)->firstOrFail();

        if($replie->comment){
            return view('community/pages/replies/show', compact('replie'));
        }else{
            return redirect()->back()->with('info', "Référence (commentaire) de la réponse non trouvé");
        }

    }

    public function community_replies_update(Request $request, $token): RedirectResponse
    {
        $replie = Reply::where('token', $token)->firstOrFail();

        $validatedData = $request->validate([
            'etat' => ['required','in:0,1'], // 0 = Masqué 1 = Démasqué
        ]);

        if($replie->comment){

            if ($validatedData['etat'] == 0) {
                Reply::where('token', $token)->update([  
                    'etat' => false,
                    'updated_at' => getDateTime(), 
                ]);

                return redirect()->route('community.replies.show', $replie->token)->with('success', 'Réponse masqué avec succès.');
            } 
            
            if ($validatedData['etat'] == 1) {
                Reply::where('token', $token)->update([  
                    'etat' => true,
                    'updated_at' => getDateTime(), 
                ]);

                return redirect()->route('community.replies.show', $replie->token)->with('success', 'Réponse démasqué avec succès.');
            }
            
        }else{
            return redirect()->back()->with('info', "Référence (commentaire) de la réponse non trouvé");
        }
    }

    public function community_replies_destroy($token): RedirectResponse
    {
        $replie = Reply::where('token', $token)->firstOrFail();

        if($replie->etat == true){
            return redirect()->back()->with('error', "Veuillez masqué la réponse, avant de procéder à sa suppression.");
        }

        if($replie->etat == false){

            //Suppression
            destroy_function($replie, 'Réponses');

            return redirect()->route('community.replies.index')->with('success', "Réponse supprimer avec succès");
        }

    }
}
