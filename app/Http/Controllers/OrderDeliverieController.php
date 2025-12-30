<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\OrderDeliverie;

class OrderDeliverieController extends Controller
{
    // Function backend ///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////// Function backend ////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// Function backend ///////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////// Function backend ///////////////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////// Function backend ///////////////////////////////
    public function backend_orderDeliveries_index(): View
    {
        $orderDeliveries = OrderDeliverie::get();
        return view('backend/pages/orderDeliveries/index', compact('orderDeliveries'));
    }

    public function backend_orderDeliveries_show($token): View
    {
        $orderDeliverie = OrderDeliverie::where('token', $token)->firstOrFail();

        return view('backend/pages/orderDeliveries/show', compact('orderDeliverie'));
    }

    public function backend_orderDeliveries_updateStatus(Request $request, $token)
    {
        // Validation des données
        $request->validate([
            'order_status' => 'required|in:pending,processing_in_progress,processing_completed,delivery_in_progress,delivered,cancel',
            'update_delivery_date' => 'nullable|boolean'
        ]);

        if($request->order_status == 'cancel') {
            // Si le statut est "cancel", on peut mettre à jour la date de livraison
            return redirect()->back();
        }

        // Trouver la livraison
        $orderDeliverie = OrderDeliverie::where('token', $token)->firstOrFail();

        // Récupérer la commande $order
        $order = $orderDeliverie->order;
        // Récupérer les deux livraisons de la commande
        $firstDelivery = $order->orderDeliveries->where('numero', 1)->first();
        $secondDelivery = $order->orderDeliveries->where('numero', 2)->first();

        if($orderDeliverie->numero == 2 && $firstDelivery->order_status != 'cancel') {
            return redirect()->back()->with('info', 'La deuxième livraison ne peut être traitée que si la première commande est annulée.');
        }

        // si la livraison est annulée
        if ($orderDeliverie->order_status === 'cancel') {
            // Faire un redirect back()
            return redirect()->back()->with('info', 'La livraison a été annulée, plus aucune action ne peut être effectuée.');
        }

        // si la livraison est éffectuée
        if ($orderDeliverie->order_status === 'delivered') {
            // Faire un redirect back()
            return redirect()->back()->with('info', 'La livraison a été effectuée, plus aucune action ne peut être effectuée.');
        }
            
        // Empêcher la régression du statut
        // Liste des transitions autorisées
        $allowedTransitions = [
            'pending' => ['processing_in_progress', 'cancel'],
            'processing_in_progress' => ['processing_completed', 'cancel'],
            'processing_completed' => ['delivery_in_progress', 'cancel'],
            'delivery_in_progress' => ['delivered', 'cancel'],
            'delivered' => ['cancel'],
        ];

        $currentStatus = $orderDeliverie->order_status;
        $newStatus = $request->order_status;

        // Vérifier si la transition est autorisée
        if (!in_array($newStatus, $allowedTransitions[$currentStatus] ?? [])) {
            return redirect()->back()->with('info', 'Erreur de statut de livraison.');
        }

        // Sauvegarder l'ancien statut pour comparaison
        $oldStatus = $orderDeliverie->order_status;

        // Mettre à jour le statut
        $orderDeliverie->order_status = $newStatus;
        $orderDeliverie->delivery_date = $newStatus === 'delivered' ? getDateTime() : null;
        $orderDeliverie->save();
        
        // Message de succès personnalisé selon le statut
        $statusMessages = [
            'pending' => 'La livraison est maintenant en attente.',
            'processing_in_progress' => 'Le traitement de la livraison a commencé.',
            'processing_completed' => 'Le traitement de la livraison est terminé.',
            'delivery_in_progress' => 'La livraison est en cours.',
            'delivered' => 'La livraison a été marquée comme livrée.',
            'cancel' => 'La livraison a été annulée.'
        ];
        
        $message = $statusMessages[$newStatus] ?? 'Le statut de la livraison a été mis à jour.';
        
        return redirect()->route('backend.orderDeliveries.show', $token)->with('success', $message);

    }

}
