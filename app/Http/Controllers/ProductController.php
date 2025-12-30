<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ProductSupplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Function backend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function backend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function backend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function backend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function backend ///////////////////////////////
    public function backend_products_index(): View
    {
        // $products = Product::take(12)->get();
        $products = Product::get();
        return view('backend/pages/products/index', compact('products'));
    }

    public function backend_products_create(): View
    {
        $categories = Category::all();
        $suppliers = Supplier::all();
        return view('backend/pages/products/create', compact('categories', 'suppliers'));
    }
    
    public function backend_products_store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            // Produit infos
            'name' => ['required', 'string', 'max:100', 'unique:products,name'],
            'purchase_price' => ['required', 'numeric'],
            'sale_price' => ['required', 'numeric'],
            'description' => ['required', 'string', 'min:5'],
            'is_perishable' => ['required', 'in:0,1'],
            'categorie_token' => ['required', 'exists:categories,token'],
            // Infos fournisseur
            'supplier_token.*' => ['required','exists:suppliers,token'],
            'unit_price.*' => ['required','numeric','min:1'],
            //Produit image
            'path_img.*' => ['image', 'mimes:jpeg,png', 'max:2048'],
        ]);
        
        // Récupération de la catégorie à base du 'token'
        $categorie = Category::where('token', $validatedData['categorie_token'])->firstOrFail();

        // Vérifier si le nombre d'images est supérieur à 6
        if ($request->hasFile('path_img') && count($request->file('path_img')) > 6) {
            return redirect()->back()->with('error', 'Vous ne pouvez pas uploader plus de 6 images.');
        }
        
        $token = Str::random(10);
        while(Product::where('token', $token)->exists()) {
            $token = Str::random(10);
        }

        // Traitement "is_perishable"
        if($validatedData['is_perishable'] == 0){
            $is_perishable = false;
        }
        if($validatedData['is_perishable'] == 1){
            $is_perishable = true;
        }
        
        $product = Product::create([
            'name' => $validatedData['name'],
            'purchase_price' => $validatedData['purchase_price'],
            'sale_price' => $validatedData['sale_price'],
            'description' => $validatedData['description'],
            'is_perishable' => $is_perishable,
            'categorie_id' => $categorie->id,
            'user_id' => $request->user()->id,
            'token' => $token, 
            'created_at' => getDateTime(), 
            'updated_at' => getDateTime(), 
        ]);

        // Traitement des fournisseurs
        foreach ($validatedData['supplier_token'] as $index => $token) {
            $supplier = Supplier::where('token', $token)->firstOrFail();
            if($supplier){
                $price = $validatedData['unit_price'][$index];
            
                $token = Str::random(10);
                while(ProductSupplier::where('token', $token)->exists()) {
                    $token = Str::random(10);
                }

                // Exemple : stocker dans une table pivot ou une table dédiée
                $product->suppliers()->attach($supplier->id, ['token' => $token, 'unit_price' => $price, 'created_at' => getDateTime(), 'updated_at' => getDateTime() ]);

                // ProductSupplier::create([
                //     'product_id' => $product->id,
                //     'supplier_token' => $token,
                //     'unit_price' => $price,
                // ]);

            }else{
                return redirect()->back()->with('error', "Fournisseur non trouvé, Token = $token");
            }
        }

        // Enregistrement des images
        foreach ($request->file('path_img') as $file) {
            // Générer un nom de fichier unique basé sur la date et l'heure
            $path_img = Str::random(50);
            $fileName = "image_du_" . getDateTime()->format('d_M_Y-H_i_s') . "_" . $path_img . "." . $file->getClientOriginalExtension();

            // Stocker le fichier avec le nouveau nom dans le dossier spécifié
            $filepath_img = Storage::disk('public')->putFileAs('others/all/products/images', $file, $fileName);

            $product->images()->create([
                'path_img' => $filepath_img,
                'created_at' => getDateTime(), 
                'updated_at' => getDateTime(), 
            ]);
        }

        return redirect()->route('backend.products.show', $product->token)->with('success', 'Produit créer avec succès.');
    }

    public function backend_products_show($token): View
    {
        $product = Product::where('token', $token)->firstOrFail();
        $suppliers = $product->suppliers;

        return view('backend/pages/products/show',  compact('product', 'suppliers'));
    }

    public function backend_products_edit($token): View
    {
        $product = Product::where('token', $token)->firstOrFail();
        $categories = Category::all();
        $suppliers = Supplier::all();
        
        return view('backend/pages/products/edit', compact('categories', 'suppliers', 'product'));
    }

    public function backend_products_update(Request $request, $token): RedirectResponse
    {
        $product = Product::where('token', $token)->firstOrFail();

        $validatedData = $request->validate([
            // Produit infos
            'name' => ['required', 'string', 'max:100', 'unique:products,name,' . $product->id],
            'purchase_price' => ['required', 'numeric'],
            'sale_price' => ['required', 'numeric'],
            'description' => ['required', 'string', 'min:5'],
            'is_perishable' => ['required', 'in:0,1'],
            'categorie_token' => ['required', 'exists:categories,token'],
            // Infos fournisseur
            'supplier_token.*' => ['required','exists:suppliers,token'],
            'unit_price.*' => ['required','numeric','min:1'],
            //Produit image
            'path_img.*' => ['nullable', 'mimes:jpeg,png', 'max:2048'],
        ]);
        
        // Récupération de la catégorie à base du 'token'
        $categorie = Category::where('token', $validatedData['categorie_token'])->firstOrFail();

        // Vérifier si le nombre d'images est supérieur à 6
        if ($request->hasFile('path_img') && count($request->file('path_img')) > 6) {
            return redirect()->back()->with('error', 'Vous ne pouvez pas uploader plus de 6 images.');
        }
        
        // Traitement "is_perishable"
        if($validatedData['is_perishable'] == 0){
            $is_perishable = false;
        }
        if($validatedData['is_perishable'] == 1){
            $is_perishable = true;
        }
        
        Product::where('token', $token)->where('id', $product->id)->update([
            'name' => $validatedData['name'],
            'purchase_price' => $validatedData['purchase_price'],
            'sale_price' => $validatedData['sale_price'],
            'description' => $validatedData['description'],
            'is_perishable' => $is_perishable,
            'categorie_id' => $categorie->id,
            'updated_at' => getDateTime(), 
        ]);
        
        // Traitement des fournisseurs
        if ($validatedData['supplier_token']) {
            // Supprimer tous les liens
            $product->suppliers()->detach();

            foreach ($validatedData['supplier_token'] as $index => $token) {
                $supplier = Supplier::where('token', $token)->firstOrFail();
                if($supplier){
                    $price = $validatedData['unit_price'][$index];
                
                    $token = Str::random(10);
                    while(ProductSupplier::where('token', $token)->exists()) {
                        $token = Str::random(10);
                    }
    
                    // Exemple : stocker dans une table pivot ou une table dédiée
                    $product->suppliers()->attach($supplier->id, ['token' => $token, 'unit_price' => $price, 'created_at' => getDateTime(), 'updated_at' => getDateTime() ]);
    
                    // ProductSupplier::create([
                    //     'product_id' => $product->id,
                    //     'supplier_token' => $token,
                    //     'unit_price' => $price,
                    // ]);
    
                }else{
                    return redirect()->back()->with('error', "Fournisseur non trouvé, Token = $token");
                }
            }
        }

        // Traitement des images
        if ($request->hasFile('path_img')){
            // Supprimer les fichiers physiques
            foreach ($product->images as $image) {
                // Vérifier si ce n'est pas une image par défaut ?
                if ($image->path_img && !Str::contains($image->path_img, 'default')) {
                    Storage::disk('public')->delete($image->path_img);
                }
            }
            
            // Supprimer les enregistrements images
            $product->images()->delete();

            // Enregistrement des images
            foreach ($request->file('path_img') as $file) {
                // Générer un nom de fichier unique basé sur la date et l'heure
                $path_img = Str::random(50);
                $fileName = "image_du_" . getDateTime()->format('d_M_Y-H_i_s') . "_" . $path_img . "." . $file->getClientOriginalExtension();

                // Stocker le fichier avec le nouveau nom dans le dossier spécifié
                $filepath_img = Storage::disk('public')->putFileAs('others/all/products/images', $file, $fileName);

                $product->images()->create([
                    'path_img' => $filepath_img,
                    'created_at' => getDateTime(), 
                    'updated_at' => getDateTime(), 
                ]);
            }
        }

        return redirect()->route('backend.products.show', $product->token)->with('success', 'Produit mis à jour avec succès.');
    }

    public function backend_products_destroy($token): RedirectResponse
    {
        // Rechercher le produit à supprimer en utilisant le token
        $product = Product::where('token', $token)->first();

        // Si des packs sont liées ce produit 
        if($product->packs->count() > 0) {
            return redirect()->back()->with('warning', "Veuillez discocier ce produit de ses packs, avant de procéder à la suppression du produit");
        } else {
            
            //Suppression
            destroy_function($product, 'Products');

            // Supprimer les fichiers images physiques existant
            foreach ($product->images as $image) {
                // Vérifier si ce n'est pas une image par défaut ?
                if ($image->path_img && !Str::contains($image->path_img, 'default')) {
                    Storage::disk('public')->delete($image->path_img);
                }
            }

            // Supprimer les enregistrements images
            $product->images()->delete();

            return redirect()->route('backend.products.index')->with('success', "Produit supprimer avec succès");
        }
    }

    //...

    public function backend_products_packs($token){
        $product = Product::where('token', $token)->firstOrFail();
        $packs = $product->packs;

        return view('backend/pages/products/others/packs',  compact('product', 'packs'));
    }
}
