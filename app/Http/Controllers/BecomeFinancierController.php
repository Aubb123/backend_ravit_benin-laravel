<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\BecomeFinancier;
use Illuminate\Http\RedirectResponse;

class BecomeFinancierController extends Controller
{
    public function backend_become_financiers_index(): View
    {
        $become_financiers = BecomeFinancier::orderBy('created_at', 'desc')->get();
        return view('backend/pages/become_financier/index', compact('become_financiers'));
    }

    public function backend_become_financiers_show($token): View
    {
        $becomeFinancier = BecomeFinancier::where('token', $token)->firstOrFail();
        return view('backend/pages/become_financier/show', compact('becomeFinancier'));
    }

    public function backend_become_financiers_update(Request $request, $token): RedirectResponse
    {
        $becomeFinancier = BecomeFinancier::where('token', $token)->firstOrFail();

        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $becomeFinancier->status = $request->input('status');
        $becomeFinancier->updated_at = getDateTime();
        $becomeFinancier->save();

        return redirect()->route('backend.become.financiers.show', $token)->with('success', 'Statut de la demande mis à jour avec succès.');
    }

}
