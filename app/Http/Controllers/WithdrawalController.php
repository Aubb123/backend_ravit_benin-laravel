<?php

namespace App\Http\Controllers;

use App\Models\Withdrawal;
use Illuminate\Http\Request;

class WithdrawalController extends Controller
{
    public function backend_withdrawals_index()
    {
        // Code pour afficher la liste des retraits
        $withdrawals = Withdrawal::all();
        return view('backend/pages/withdrawals/index', compact('withdrawals'));
    }

    public function backend_withdrawals_show($token)
    {
        // Code pour afficher un retrait spécifique
        $withdrawal = Withdrawal::where('token', $token)->firstOrFail();
        return view('backend/pages/withdrawals/show', compact('withdrawal'));
    }

    public function backend_withdrawals_update(Request $request, $token)
    {
        // Validation des données
        $request->validate([
            'status' => 'required|in:accept,rejected,processing_completed',
            'answer_admins' => 'required|string|max:5000',
        ], [
            'status.required' => 'Le statut est requis.',
            'status.in' => 'Le statut sélectionné n\'est pas valide.',
            'answer_admins.required' => 'La réponse de l\'administrateur est requise.',
            'answer_admins.max' => 'La réponse ne peut pas dépasser 5000 caractères.',
        ]);

        // Récupérer le retrait par son token
        $withdrawal = Withdrawal::where('token', $token)->firstOrFail();

        if($withdrawal->status === $request->status) {
            return redirect()->back()->withErrors(['status' => 'Le retrait est déjà dans le statut sélectionné.'])->withInput();
        }

        if($withdrawal->status === 'processing_completed') {
            return redirect()->back()->withErrors(['status' => 'Le retrait est déjà marqué comme terminé.'])->withInput();
        }

        if($withdrawal->status === 'rejected') {
            return redirect()->back()->withErrors(['status' => 'Le retrait est déjà marqué comme rejeté.'])->withInput();
        }
            
        // Récupérer l'auteur du retrait
        $user = $withdrawal->user;

        // Si retrait provient de caution déduire le montant de la caution
        if ($withdrawal->from == 'caution') {

            // Si le retrait est accepté et traité
            if ($request->status === 'processing_completed') {

                // Récupérer ces du
                $pendingOrdersAmount = get_totalAmountDue($user->token)['unpaidOrders'];

                // Retirer le montant des commandes en cours du solde de caution disponible
                $availableCautionBalance = $user->caution_balance - $pendingOrdersAmount;
                if ($availableCautionBalance < $withdrawal->amount) {
                    return redirect()->back()->withErrors(['status' => 'Solde de caution insuffisant en tenant compte des commandes en cours non payées. Retrait impossible.'])->withInput();
                }
            }
    
            if ($request->status === 'processing_completed') {
                // Récupérer à nouveau le retrait mis à jour
                $withdrawal = Withdrawal::where('token', $token)->firstOrFail();

                // Déduire le montant de la caution
                $user->caution_balance = $user->caution_balance - $withdrawal->amount;
                $user->updated_at = getDateTime();
                $user->save();
            }

        }

        // Si retrait provient de solde principale déduire le montant de la caution
        if ($withdrawal->from == 'pay') {

            if ($request->status === 'processing_completed') {
                // Récupérer l'auteur du retrait
                $user = $withdrawal->user;
                
                // Vérifier si l'utilisateur dispose d'assez de fond sur ça balance simple afin d'éffectuer le retrait
                if($withdrawal->amount > $user->balance){
                    return redirect()->back()->with('error', 'L\'utilisateur n\'a pas assez de fond sur ça balance');
                }

                // Déduire le montant du solde principal
                $user->balance = $user->balance - $withdrawal->amount;
                $user->updated_at = getDateTime();
                $user->save();
            }
        }

            // Mettre à jour le retrait
            $withdrawal->update([
                'status' => $request->status,
                'answer_admins' => $request->answer_admins,
                'updated_at' => getDateTime(),
            ]);

        // Message de succès personnalisé selon le statut
        $successMessages = [
            'accept' => 'Le retrait a été accepté avec succès.',
            'rejected' => 'Le retrait a été rejeté.',
            'processing_completed' => 'Le retrait a été marqué comme terminé.',
        ];

        return redirect()->back()->with('success', $successMessages[$request->status]);
    }

}
