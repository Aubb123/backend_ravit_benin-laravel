<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class FaqController extends Controller
{
    // Function backend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function backend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function backend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function backend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function backend ///////////////////////////////

    public function backend_faqs_index(): View
    {
        $faqs = Faq::get();
        return view('backend/pages/faqs/index', compact('faqs'));
    }

    public function backend_faqs_create(): View
    {
        return view('backend/pages/faqs/create');
    }

    public function backend_faqs_store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'etat' => ['required', 'in:0,1'],
        ]);

        $token = Str::random(10);
        while(Faq::where('token', $token)->exists()) {
            $token = Str::random(10);
        }

        $faq = Faq::create([
            'title' => $validatedData['title'],
            'description' => $validatedData['description'],
            'token' => $token, 
            'etat' => $validatedData['etat'],
            'user_id' => $request->user()->id,
            'created_at' => getDateTime(), 
            'updated_at' => getDateTime(), 
        ]);
        
        return redirect()->route('backend.faqs.show', $faq->token)->with('success', 'Faq créer avec succès.');
    }

    public function backend_faqs_show($token): View
    {
        $faq = Faq::where('token', $token)->firstOrFail();

        return view('backend/pages/faqs/show', compact('faq'));
    }

    public function backend_faqs_edit($token): View
    {
        $faq = Faq::where('token', $token)->firstOrFail();
        return view('backend/pages/faqs/edit', compact('faq'));
    }

    public function backend_faqs_update(Request $request, $token): RedirectResponse
    {
        $faq = Faq::where('token', $token)->firstOrFail();

        $validatedData = $request->validate([
            'title' => ['required', 'string', 'max:255', 'unique:faqs,title,' . $faq->id],
            'description' => ['required', 'string'],
            'etat' => ['required', 'in:0,1'],
        ]);

        Faq::where('token', $token)->update([
            'title' => $validatedData['title'],
            'description' => $validatedData['description'],
            'etat' => $validatedData['etat'],
            'updated_at' => getDateTime(), 
        ]);

        return redirect()->route('backend.faqs.show', $faq->token)->with('success', 'Faq mise à jour avec succès.');
    }

    public function backend_faqs_destroy($token): RedirectResponse
    {
        $faq = Faq::where('token', $token)->firstOrFail();
        
        if($faq->etat == true){
            return redirect()->back()->with('error', "Veuillez masqué le faq, avant de procéder à sa suppression.");
        }

        if($faq->etat == false){
            //Suppression
            destroy_function($faq, 'Faqs');

            return redirect()->route('backend.faqs.index')->with('success', "Faq supprimer avec succès");
        }
    }
}
