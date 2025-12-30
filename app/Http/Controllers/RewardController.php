<?php

namespace App\Http\Controllers;

use App\Models\Reward;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class RewardController extends Controller
{
    // Function backend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function backend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function backend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function backend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function backend ///////////////////////////////
    public function backend_rewards_index(): View
    {
        $rewards = Reward::get();
        return view('backend/pages/rewards/index', compact('rewards'));
    }

    public function backend_rewards_create(): View
    {
        return view('backend/pages/rewards/create');
    }
    
    public function backend_rewards_store(Request $request): RedirectResponse
    { 
        $validatedData = $request->validate([
            'label' => ['required', 'string', 'max:255', 'unique:rewards,label'],
            'condition' => ['required', 'numeric'],
            'description' => ['required', 'string', 'min:5'],
            'path_img' => ['required', 'image', 'mimes:png,jpg', 'max:5000'],
            'etat' => ['required', 'in:0,1'],
        ]);
        
        $token = Str::random(10);
        while(Reward::where('token', $token)->exists()) {
            $token = Str::random(10);
        }

        // Traitement "etat"
        if($validatedData['etat'] == 0){
            $etat = false;
        }
        if($validatedData['etat'] == 1){
            $etat = true;
        }

        if ($request->hasFile('path_img')) {
            // Générer un nom de fichier unique basé sur la date et l'heure
            $path_img = Str::random(50);
            $fileName = "image_du_" . getDateTime()->format('d_M_Y-H_i_s') . "_" . $path_img . "." . $validatedData['path_img']->getClientOriginalExtension();

            // Stocker le fichier avec le nouveau nom dans le dossier spécifié
            $filepath_img = Storage::disk('public')->putFileAs('others/all/rewards/images', $validatedData['path_img'], $fileName);
        }else{
            return redirect()->back()->with('info', "Erreur, Image requis");
        }
        
        $reward = Reward::create([
            'label' => $validatedData['label'],
            'condition' => $validatedData['condition'],
            'description' => $validatedData['description'],
            'etat' => $etat,
            'path_img' => $filepath_img,
            'user_id' => $request->user()->id,
            'token' => $token, 
            'created_at' => getDateTime(), 
            'updated_at' => getDateTime(), 
        ]);

        return redirect()->route('backend.rewards.show', $reward->token)->with('success', 'Récompense créer avec succès.');
    }

    public function backend_rewards_show($token): View
    {
        $reward = Reward::where('token', $token)->firstOrFail();
        return view('backend/pages/rewards/show',  compact('reward'));
    }

    public function backend_rewards_edit($token): View
    {
        $reward = Reward::where('token', $token)->firstOrFail();

        return view('backend/pages/rewards/edit', compact('reward'));
    }

    public function backend_rewards_update(Request $request, $token): RedirectResponse
    {  
        $reward = Reward::where('token', $token)->firstOrFail();

        $validatedData = $request->validate([
            'label' => ['required', 'string', 'max:255', 'unique:rewards,label,' . $reward->id],
            'condition' => ['required', 'numeric'],
            'description' => ['required', 'string', 'min:5'],
            'etat' => ['required', 'in:0,1'],
            'path_img' => ['nullable', 'image', 'mimes:png,jpg', 'max:5000'],
        ]);
        
        // Traitement "etat"
        if($validatedData['etat'] == 0){
            $etat = false;
        }
        if($validatedData['etat'] == 1){
            $etat = true;
        }

        if ($request->hasFile('path_img')) {
            // Générer un nom de fichier unique basé sur la date et l'heure
            $path_img = Str::random(50);
            $fileName = "image_du_" . getDateTime()->format('d_M_Y-H_i_s') . "_" . $path_img . "." . $validatedData['path_img']->getClientOriginalExtension();

            // Stocker le fichier avec le nouveau nom dans le dossier spécifié
            $filepath_img = Storage::disk('public')->putFileAs('others/all/rewards/images', $validatedData['path_img'], $fileName);

            if ($reward->path_img && !Str::contains($reward->path_img, 'default')) {
                Storage::disk('public')->delete($reward->path_img);
            }

        }else{
            
            $filepath_img = $reward->path_img;
        }

        Reward::where('id', $reward->id)->where('token', $token)->update([
            'label' => $validatedData['label'],
            'condition' => $validatedData['condition'],
            'description' => $validatedData['description'],
            'path_img' => $filepath_img,
            'etat' => $etat,
            'updated_at' => getDateTime(), 
        ]);

        return redirect()->route('backend.rewards.show', $reward->token)->with('success', 'Récompense mise à jour avec succès.');
    }

    public function backend_rewards_destroy($token): RedirectResponse
    {
        // Rechercher la récompense à supprimer en utilisant le token
        $reward = Reward::where('token', $token)->first();

        if($reward->etat == true){
            return redirect()->back()->with('error', "Veuillez rendre indisponible la récompense, avant de procéder à sa suppression.");
        }

        if($reward->etat == false){
            // Si des réclamations sont liées cette récompense 
            if($reward->claims->count() > 0) {
                return redirect()->back()->with('warning', "Veuillez supprimer toutes les réclamation(s) liée(s) à cette récompense , avant de procéder à la suppression de celle-ci");
            } else {

                //Suppression
                destroy_function($reward, 'Récompense');

                return redirect()->route('backend.rewards.index')->with('success', "Récompense supprimer avec succès");
            }
        }
        
    }

    // ...

    public function backend_rewards_claims($token): View
    {
        $reward = Reward::where('token', $token)->firstOrFail();
        $claims = $reward->claims;

        return view('backend/pages/rewards/others/claims', compact('reward', 'claims'));
    }
}
