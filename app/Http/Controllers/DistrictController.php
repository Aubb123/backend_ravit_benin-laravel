<?php

namespace App\Http\Controllers;

use App\Models\District;
use Illuminate\View\View;
use App\Models\Municipality;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class DistrictController extends Controller
{
    public function backend_districts_index(): View
    {
        $districts = District::orderBy('created_at', 'desc')->get();

        return view('backend/pages/districts/index', compact('districts'));
    }

    public function backend_districts_create(): View
    {
        $municipalities = Municipality::orderBy('name', 'asc')->get();
        return view('backend/pages/districts/create', compact('municipalities'));
    }

    public function backend_districts_store(Request $request): RedirectResponse
    {
        
        $request->validate([
            'municipalitie_id' => 'nullable|exists:municipalities,id',
            'name' => 'required|string|max:255|unique:districts,name',
            'delivery_amount' => 'required|integer|min:0',
            'is_active' => 'required|in:0,1',
        ]);

        District::create([
            'municipalitie_id' => $request->input('municipalitie_id') ?? null,
            'name' => $request->input('name'),
            'delivery_amount' => $request->input('delivery_amount'),
            'is_active' => $request->input('is_active'),
            'created_at' => getDateTime(),
            'updated_at' => getDateTime(),
        ]);

        return redirect()->route('backend.districts.index')->with('success', 'District créé avec succès.');
    }

    public function backend_districts_edit($id): View
    {
        $district = District::where('id', $id)->firstOrFail();
        $municipalities = Municipality::orderBy('name', 'asc')->get();

        return view('backend/pages/districts/edit', compact('district', 'municipalities'));
    }

    public function backend_districts_update(Request $request, $id): RedirectResponse
    {
        $district = District::where('id', $id)->firstOrFail();

        $request->validate([
            'municipalitie_id' => 'nullable|exists:municipalities,id',  
            'name' => 'required|string|max:255|unique:districts,name,' . $district->id,
            'delivery_amount' => 'required|integer|min:0',
            'is_active' => 'required|in:0,1',
        ]);

        $district->municipalitie_id = $request->input('municipalitie_id') ?? null;
        $district->name = $request->input('name');
        $district->delivery_amount = $request->input('delivery_amount');
        $district->is_active = $request->input('is_active');
        $district->updated_at = getDateTime();
        $district->save();

        return redirect()->route('backend.districts.index')->with('success', 'District mis à jour avec succès.');
    }

    public function backend_districts_destroy($id): RedirectResponse
    {
        // Impossible de supprimer un district pour le moment faire une mise à jour du statut is_active à la place
        return redirect()->route('backend.districts.index')->with('info', 'Fonctionnalité de suppression de district non disponible pour le moment. Veuillez mettre à jour le statut du district à la place.');

    }

}
