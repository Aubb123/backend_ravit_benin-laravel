<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    // Function backend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function backend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function backend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function backend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function backend ///////////////////////////////
    public function backend_contacts_index(): View
    {
        $contacts = Contact::with(['objet', 'user'])->get();
        return view('backend/pages/contacts/index', compact('contacts'));
    }

    public function backend_contacts_show($token): View
    {
        $contact = Contact::where('token', $token)->firstOrFail();
        $contact->load(['objet', 'user']); // Charge les relations spécifiques
        return view('backend/pages/contacts/show', compact('contact'));
    }

    public function backend_contacts_destroy($token): RedirectResponse
    {
        $contact = Contact::where('token', $token)->firstOrFail();
        if($contact){
            //Suppression
            destroy_function($contact, 'Contacts');

            return redirect()->route('backend.contacts.index')->with('success', "Supprimer avec succès");
        }else{
            return abort('404');
        }
    }
}
