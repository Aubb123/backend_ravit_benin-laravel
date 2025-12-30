<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Propaganistas\LaravelPhone\PhoneNumber;
// use Propaganistas\LaravelPhone\Rules\PhoneNumber;

class SupplierController extends Controller
{
 // Function backend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function backend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function backend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function backend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function backend ///////////////////////////////
    public function backend_suppliers_index(): View
    {
        $suppliers = Supplier::get();
        return view('backend/pages/suppliers/index', compact('suppliers'));
    }

    public function backend_suppliers_create(): View
    {
        return view('backend/pages/suppliers/create');
    }
    
    public function backend_suppliers_store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:suppliers,name'],
            'email' => ['nullable', 'string', 'email', 'max:100'],
            'full_phone' => ['required', 'numeric'],
            'phone' => ['required', 'numeric'],
            'address' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ]);
        
        $token = Str::random(10);
        while(Supplier::where('token', $token)->exists()) {
            $token = Str::random(10);
        }

        $supplier = Supplier::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'phone' => $validatedData['full_phone'],
            'address' => $validatedData['address'],
            'notes' => $validatedData['notes'],
            'token' => $token,
            'created_at' => getDateTime(), 
            'updated_at' => getDateTime(), 
        ]);

        return redirect()->route('backend.suppliers.show', $supplier->token)->with('success', 'Fournisseur créer avec succès.');
    }

    public function backend_suppliers_show($token): View
    {
        $supplier = Supplier::where('token', $token)->firstOrFail();

        return view('backend/pages/suppliers/show', compact('supplier'));
    }

    public function backend_suppliers_edit($token): View
    {
        $supplier = Supplier::where('token', $token)->firstOrFail();

        return view('backend/pages/suppliers/edit', compact('supplier'));
    }

    public function backend_suppliers_update(Request $request, $token): RedirectResponse
    { 
        $supplier = Supplier::where('token', $token)->firstOrFail();
        
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:suppliers,name,'. $supplier->id],
            'email' => ['nullable', 'string', 'email', 'max:100'],
            'full_phone' => ['required', 'numeric'],
            'phone' => ['required', 'numeric'],
            'address' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ]);
        
        $token = Str::random(10);
        while(Supplier::where('token', $token)->exists()) {
            $token = Str::random(10);
        }

        Supplier::where('id', $supplier->id)->where('token', $supplier->token)->update([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'phone' => $validatedData['full_phone'],
            'address' => $validatedData['address'],
            'notes' => $validatedData['notes'],
            'updated_at' => getDateTime(), 
        ]);

        return redirect()->route('backend.suppliers.show', $supplier->token)->with('success', 'Fournisseur mis à jour avec succès.');
    }

    public function backend_suppliers_destroy($token): RedirectResponse
    {
        // Rechercher le fournisseur à supprimer en utilisant le token
        $supplier = Supplier::where('token', $token)->first();

            // Si des commentaires sont liées ce fournisseur 
            if($supplier->products->count() > 0) {
                return redirect()->back()->with('warning', "Veuillez supprimer toutes les produit(s) liée(s) à ce fournisseur, avant de procéder à la suppression du fournisseur");
            } else {
                //Suppression
                destroy_function($supplier, 'Suppliers');

                return redirect()->route('backend.suppliers.index')->with('success', "Fournisseur supprimer avec succès");
            }
    }

    // ...

    public function backend_suppliers_products($token): View
    {
        $supplier = Supplier::where('token', $token)->firstOrFail();
        $products = $supplier->products;

        return view('backend/pages/suppliers/others/products', compact('supplier', 'products'));
    }
}
