<?php

namespace App\Http\Controllers;

use App\Models\Pack;
use App\Models\Product;
use Illuminate\View\View;
use App\Models\PackProduct;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class PackController extends Controller
{
    // Function backend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function backend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function backend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function backend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function backend ///////////////////////////////
    public function backend_packs_index(): View
    {
        $packs = Pack::get();
        return view('backend/pages/packs/index', compact('packs'));
    }
    
    public function backend_packs_create(): View
    {
        $products = Product::all();
        return view('backend/pages/packs/create', compact('products'));
    }
    
    public function backend_packs_store(Request $request): RedirectResponse
    {   // dd($request);
        $validatedData = $request->validate([
            // Pack infos
            'name' => ['required', 'string', 'max:100', 'unique:packs,name'],
            'description' => ['required', 'string', 'min:5'],
            'etat' => ['required', 'in:0,1'],
            //Pack image
            'path_img.*' => ['image', 'mimes:jpeg,png', 'max:2048'],
            // Infos produit
            'product_token.*' => ['required','exists:products,token'],
            'qty.*' => ['required','numeric','min:1'],
        ]);

        // Vérifier si le nombre d'images est supérieur à 6
        if ($request->hasFile('path_img') && count($request->file('path_img')) > 6) {
            return redirect()->back()->with('error', 'Vous ne pouvez pas uploader plus de 6 images.');
        }
        
        $token = Str::random(10);
        while(Pack::where('token', $token)->exists()) {
            $token = Str::random(10);
        }

        // Traitement "etat"
        if($validatedData['etat'] == 0){
            $etat = false;
        }
        if($validatedData['etat'] == 1){
            $etat = true;
        }
        
        $pack = Pack::create([
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],
            'user_id' => $request->user()->id,
            'etat' => $etat,
            'token' => $token, 
            'created_at' => getDateTime(), 
            'updated_at' => getDateTime(), 
        ]);

        // Traitement des produits
        foreach ($validatedData['product_token'] as $index => $token) {
            $product = Product::where('token', $token)->firstOrFail();
            if($product){
                $qty = $validatedData['qty'][$index];
            
                $token = Str::random(10);
                while(PackProduct::where('token', $token)->exists()) {
                    $token = Str::random(10);
                }

                // Exemple : stocker dans une table pivot ou une table dédiée
                $pack->products()->attach($product->id, ['token' => $token, 'qty' => $qty, 'created_at' => getDateTime(), 'updated_at' => getDateTime() ]);

            }
        }

        // Enregistrement des images
        foreach ($request->file('path_img') as $file) {
            // Générer un nom de fichier unique basé sur la date et l'heure
            $path_img = Str::random(50);
            $fileName = "image_du_" . getDateTime()->format('d_M_Y-H_i_s') . "_" . $path_img . "." . $file->getClientOriginalExtension();

            // Stocker le fichier avec le nouveau nom dans le dossier spécifié
            $filepath_img = Storage::disk('public')->putFileAs('others/all/packs/images', $file, $fileName);

            $pack->images()->create([
                'path_img' => $filepath_img,
                'created_at' => getDateTime(), 
                'updated_at' => getDateTime(), 
            ]);
        }

        return redirect()->route('backend.packs.show', $pack->token)->with('success', 'Pack créer avec succès.');
    }

    public function backend_packs_show($token): View
    {
        $pack = Pack::where('token', $token)->firstOrFail();
        $products = $pack->products;

        return view('backend/pages/packs/show',  compact('pack', 'products'));
    }

    public function backend_packs_edit($token): View
    {
        $pack = Pack::where('token', $token)->firstOrFail();
        $products = Product::all();
        
        return view('backend/pages/packs/edit', compact('pack', 'products'));
    }

    public function backend_packs_update(Request $request, $token): RedirectResponse
    {
        $pack = Pack::where('token', $token)->firstOrFail();

        $validatedData = $request->validate([ 
            // Pack infos
            'name' => ['required', 'string', 'max:100', 'unique:packs,name,' . $pack->id],
            'description' => ['required', 'string', 'min:5'],
            'etat' => ['required', 'in:0,1'],
            //Pack image
            'path_img.*' => ['nullable', 'mimes:jpeg,png', 'max:2048'],
            // Infos produit
            'product_token.*' => ['required','exists:products,token'],
            'qty.*' => ['required','numeric','min:1'],
        ]);

        // Vérifier si le nombre d'images est supérieur à 6
        if ($request->hasFile('path_img') && count($request->file('path_img')) > 6) {
            return redirect()->back()->with('error', 'Vous ne pouvez pas uploader plus de 6 images.');
        }

        // Traitement "etat"
        if($validatedData['etat'] == 0){
            $etat = false;
        }
        if($validatedData['etat'] == 1){
            $etat = true;
        }
        
        Pack::where('token', $token)->where('id', $pack->id)->update([
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],
            'etat' => $etat,
            'updated_at' => getDateTime(), 
        ]);

        if ($validatedData['product_token']) {
            // 🔁 Détacher les anciens produits
            $pack->products()->detach();

            // Traitement des produits
            foreach ($validatedData['product_token'] as $index => $token) {
                $product = Product::where('token', $token)->firstOrFail();
                if($product){
                    $qty = $validatedData['qty'][$index];
                
                    $token = Str::random(10);
                    while(PackProduct::where('token', $token)->exists()) {
                        $token = Str::random(10);
                    }

                    // Exemple : stocker dans une table pivot ou une table dédiée
                    $pack->products()->attach($product->id, ['token' => $token, 'qty' => $qty, 'created_at' => getDateTime(), 'updated_at' => getDateTime() ]);

                }
            }
        }

        // Traitement des images
        if ($request->hasFile('path_img')){
            // Supprimer les fichiers physiques
            foreach ($pack->images as $image) {
                // Vérifier si ce n'est pas une image par défaut ?
                if ($image->path_img && !Str::contains($image->path_img, 'default')) {
                    Storage::disk('public')->delete($image->path_img);
                }
            }
            
            // Supprimer les enregistrements images
            $pack->images()->delete();

            // Enregistrement des images
            foreach ($request->file('path_img') as $file) {
                // Générer un nom de fichier unique basé sur la date et l'heure
                $path_img = Str::random(50);
                $fileName = "image_du_" . getDateTime()->format('d_M_Y-H_i_s') . "_" . $path_img . "." . $file->getClientOriginalExtension();

                // Stocker le fichier avec le nouveau nom dans le dossier spécifié
                $filepath_img = Storage::disk('public')->putFileAs('others/all/packs/images', $file, $fileName);

                $pack->images()->create([
                    'path_img' => $filepath_img,
                    'created_at' => getDateTime(), 
                    'updated_at' => getDateTime(), 
                ]);
            }
        }

        return redirect()->route('backend.packs.show', $pack->token)->with('success', 'Pack mis à jour avec succès.');
    }

    public function backend_packs_destroy($token): RedirectResponse
    {
        // Rechercher le Pack à supprimer en utilisant le token
        $pack = Pack::where('token', $token)->first();

        if($pack->etat == true){
            return redirect()->back()->with('error', "Veuillez masqué le pack, avant de procéder à sa suppression.");
        }

        if($pack->etat == false){
            //Suppression
            destroy_function($pack, 'Packs');

            // Supprimer les fichiers images physiques existant
            foreach ($pack->images as $image) {
                // Vérifier si ce n'est pas une image par défaut ?
                if ($image->path_img && !Str::contains($image->path_img, 'default')) {
                    Storage::disk('public')->delete($image->path_img);
                }
            }

            // Supprimer les enregistrements images
            $pack->images()->delete();

            return redirect()->route('backend.packs.index')->with('success', "Pack supprimer avec succès");
        }
        
    }

    //...

    public function backend_packs_products($token){
        $pack = pack::where('token', $token)->firstOrFail();
        $products = $pack->products;

        return view('backend/pages/packs/others/products',  compact('pack', 'products'));
    }
}
