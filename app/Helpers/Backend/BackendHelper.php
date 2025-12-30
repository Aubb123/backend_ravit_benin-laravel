<?php

namespace App\Helpers\Backend;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Str;
use App\Services\LoggerService;
use Illuminate\Support\Facades\Storage;

class BackendHelper
{
    public static function destroy_function($entity, string $type)
    {
        //Log de conservation des données supprimées
        $data = $entity->toArray();
        LoggerService::log($data, $type);

        // Pour les images
        if ($entity->path_img && !Str::contains($entity->path_img, 'default')) {
            Storage::disk('public')->delete($entity->path_img);
        }

        // Pour les vidéos
        if ($entity->pathVdo && !Str::contains($entity->pathVdo, 'default')) {
            Storage::disk('public')->delete($entity->pathVdo);
        }

        //Supprimer les données de la base de donnée
        $entity->delete();
    }

    public static function get_firstImg($entity)
    {
        $firstEntity = $entity->images()->first();
        $firstImg = $firstEntity ? $firstEntity->path_img : "others/all/products/images/default.jpg";
        return $firstImg;
    }

    public static function chart($datas, $nameChart, $colorChart)
    {
        $labels = [];
        $values = [];
        foreach ($datas as $data) {
            $monthName = Carbon::createFromFormat('m', $data->month)->locale('fr')->monthName;
            $labels[] = $monthName;
            $values[] = $data->count;
        }
        $chartData = [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => $nameChart,
                    'backgroundColor' => $colorChart,
                    'data' => $values,
                ],
            ],
        ];

        return $chartData;
    }

    // Fonction qui permet de faire la somme du montant du de l'utilisateur
    public static function get_totalAmountDue($userToken)
    {
        $user = User::where('token', $userToken)->first();

        if($user){

            // Récupérer les commandes impayées de l'utilisateur connecté et dont le statut de paiement est 'pending' ou 'in_progress' et dont 'statut' est 'success'
            $unpaidOrders = Order::where('user_id', $user->id)->whereIn('payment_status', ['pending', 'in_progress'])->where('statut', 'success')->sum('amount_total');

            return [
                'unpaidOrders' => $unpaidOrders,
            ];

        }else{
            
            $unpaidOrders = 0;

            return [
                'unpaidOrders' => $unpaidOrders,
            ];
        }

    }
}