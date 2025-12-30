<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Mail\OrderDueDateAlert;
use App\Models\WarningNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class EmailAlertMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // Si l'utilisateur connecté est un administrateur ou superviseur
        if ($user && in_array($user->role_id, [1, 2])) {
            
            // Utiliser le cache pour éviter d'exécuter cette logique à chaque requête
            $cacheKey = 'payment_alerts_checked_' . getDateTime()->format('Y-m-d');
            
            if (!Cache::has($cacheKey)) {
                
                // Date actuelle sans heure
                $currentDate = getDateTime()->startOfDay();
                
                // Date limite (dans 3 jours)
                $alertDate = $currentDate->copy()->addDays(3);

                // Récupérer les commandes avec une date d'échéance dans les 3 prochains jours
                $orders = Order::with(['user']) // Charger la relation user
                    ->whereIn('payment_status', ['pending', 'in_progress'])
                    ->whereDate('due_date', '<=', $alertDate) // Date limite (dans 3 jours)
                    ->whereDate('due_date', '>=', $currentDate) // Date actuelle
                    ->get();

                if ($orders->count() > 0) {
                    foreach ($orders as $order) {
                        
                        // Vérifier si l'alerte n'a pas déjà été envoyée aujourd'hui
                        $alertCacheKey = 'payment_alert_sent_' . $order->id . '_' . getDateTime()->format('Y-m-d');
                        
                        if (!Cache::has($alertCacheKey)) {
                            
                            // Calculer le nombre de jours restants
                            $daysRemaining = $currentDate->diffInDays($order->due_date, false);
                            
                            try {
                                // Envoyer l'email à l'utilisateur de la commande
                                if ($order->user && $order->user->email) {

                                    $mail = Mail::to($order->email)->send(new OrderDueDateAlert($order, $daysRemaining));

                                    $warningNotification = WarningNotification::create([
                                        'user_id' => $order->user->id,
                                        'order_id' => $order->id,
                                        'days_remaining' => $daysRemaining,
                                        'due_date' => $order->due_date,
                                    ]);

                                    // Marquer l'alerte comme envoyée (cache de 24h)
                                    Cache::put($alertCacheKey, true, 86400);

                                }
                                
                            } catch (\Exception $e) {
                                Log::error("Erreur lors de l'envoi de l'alerte de paiement", [
                                    'order_id' => $order->id,
                                    'error' => $e->getMessage()
                                ]);
                            }
                        }
                    }
                }
                
                // Mettre en cache pour éviter de re-vérifier pendant 1 heure
                Cache::put($cacheKey, true, 3600);
            }
        }

        return $next($request);
    }

}
