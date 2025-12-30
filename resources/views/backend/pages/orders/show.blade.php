@extends('backend/layouts/app')

@section('title')
    dashboard/orders/show
@endsection()

@section("content")
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12 col-lg-12 mb-3">

            @include('backend/layouts/includes/orders/backend-pages-orders-show-navbar')

            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card academy-content shadow-none border">
                            <div class="card-body pt-3">
                                <div class="container">
                                    <h5>Commande {{ $order->token }}</h5>
                                    <hr class="my-4">

                                    <!-- Affichage des produits commander + Quantité -->
                                    <div class="mb-4">
                                        <h5>Contenu de la commande</h5>
                                        @php
                                            $orderContents = unserialize($order->order_contents);
                                        @endphp
                                        
                                        @if(is_array($orderContents) && !empty($orderContents))
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <thead class="table-dark">
                                                        <tr>
                                                            <th>#</th>
                                                            <th>Produit</th>
                                                            <th>Prix de vente</th>
                                                            <th>Prix d'achat</th>
                                                            <th>Quantité</th>
                                                            <th>Produit frais ?</th>
                                                            <th>Sous-total</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($orderContents as $index => $item)
                                                            @if(isset($item['productData']))
                                                                @php $product = $item['productData']; @endphp
                                                                <tr>
                                                                    <td>{{ $index + 1 }}</td>
                                                                    <td>
                                                                        <strong>{{ $product['name'] ?? 'N/A' }}</strong>
                                                                        @if(isset($product['token']))
                                                                            <br><small class="text-muted">Token: {{ $product['token'] }}</small>
                                                                        @endif
                                                                    </td>
                                                                    <td>{{ number_format($product['sale_price'] ?? 0, 0, ',', ' ') }} FCFA</td>
                                                                    <td>{{ number_format($product['purchase_price'] ?? 0, 0, ',', ' ') }} FCFA</td>
                                                                    <td>
                                                                        <span class="badge bg-primary">{{ $item['quantity'] ?? 0 }}</span>
                                                                    </td>
                                                                    <td>
                                                                        @if(isset($product['is_perishable']) && $product['is_perishable'])
                                                                            <span class="badge bg-warning">Oui</span>
                                                                        @else
                                                                            <span class="badge bg-success">Non</span>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        <strong>{{ number_format($item['subtotal'] ?? 0, 0, ',', ' ') }} FCFA</strong>
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    </tbody>
                                                    <tfoot class="table-secondary">
                                                        <tr>
                                                            <th colspan="6" class="text-end">Total :</th>
                                                            <th>
                                                                @php
                                                                    $total = collect($orderContents)->sum('subtotal');
                                                                @endphp
                                                                {{ number_format($total, 0, ',', ' ') }} FCFA
                                                            </th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        @else
                                            <div class="alert alert-warning">
                                                <i class="ri-alert-line me-2"></i>
                                                Aucun contenu de commande disponible ou format non reconnu.
                                            </div>
                                        @endif
                                        <hr>
                                    </div>

                                    <!-- Affichage de la note liée à la commande -->
                                    <div class="mb-4">
                                        <h5>Note de la commande</h5>
                                        <p>{{ $order->notes }}</p> <hr>
                                    </div>

                                    <!-- Affichage de orther_info qui contient les informations liées à l'état du pack -->
                                    @if($order->other_info)
                                    <div class="mb-4">
                                        <h5>Autres informations liées à la commande</h5>
                                        <p>État du pack</p>
                                        @php
                                            $otherInfo = unserialize($order->other_info);
                                        @endphp

                                        <div class="card bg-light">
                                            <div class="card-body">
                                                
                                                    <div class="row mb-2">
                                                        <div class="col-4">
                                                            <strong>Pack id :</strong>
                                                        </div>
                                                        <div class="col-8">
                                                            {{ $otherInfo['id']; }}
                                                        </div>
                                                    </div>
                                                    <div class="row mb-2">
                                                        <div class="col-4">
                                                            <strong>Pack token :</strong>
                                                        </div>
                                                        <div class="col-8">
                                                            {{ $otherInfo['token']; }}
                                                        </div>
                                                    </div>
                                                    <div class="row mb-2">
                                                        <div class="col-4">
                                                            <strong>Nom du pack :</strong>
                                                        </div>
                                                        <div class="col-8">
                                                            {{ $otherInfo['name']; }}
                                                        </div>
                                                    </div>
                                                    <div class="row mb-2">
                                                        <div class="col-4">
                                                            <strong>Prix de vente :</strong>
                                                        </div>
                                                        <div class="col-8">
                                                            {{ $otherInfo['sale_price']; }} FCFA
                                                        </div>
                                                    </div>
                                                    <div class="row mb-2">
                                                        <div class="col-4">
                                                            <strong>Prix d'achat :</strong>
                                                        </div>
                                                        <div class="col-8">
                                                            {{ $otherInfo['purchase_price']; }} FCFA
                                                        </div>
                                                    </div>

                                            </div>
                                        </div>
                                        <hr>
                                    </div>
                                    @endif

                                    <div class="d-flex gap-2">
                                        <a href="{{ route('backend.orders.show', $order->token) }}" class="btn btn-sm btn-warning"><i class="icon-base ri ri-eye-line icon-12px me-1"></i></a>
                                    </div> 
                                    <hr>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <h5 class="card-header">Informations client et commande</h5>
                <hr class="m-0 p-0">
                <div class="card-body">

                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Nom complet:</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ $order->fullname }}" disabled>
                    </div>

                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Email:</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ $order->email }}" disabled>
                    </div>

                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Numéro de téléphone:</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ $order->phone }}" disabled>
                    </div>

                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Pack commandé:</label>
                        @if($order->pack)
                        <a href="{{ route('backend.packs.show', $order->pack->token ?? $order->pack->id) }}">
                            <input id="defaultInput" class="form-control" type="text" value="{{ $order->pack->name ?? 'Pack #' . $order->pack->id }}" disabled>
                        </a>
                        @else
                        <input id="defaultInput" class="form-control" type="text" value="Pack introuvable (ID: {{ $order->pack_id }})" disabled>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Commande personnalisée ?</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ $order->is_customized ? 'OUI' : 'NON' }}" disabled>
                    </div>

                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Statut du paiement:</label>
                        @switch($order->payment_status)
                            @case('pending')
                                <input type="text" class="form-control bg-warning-subtle text-warning" value="En attente" disabled>
                                @break
                            @case('in_progress')
                                <input type="text" class="form-control bg-info-subtle text-info" value="En cours" disabled>
                                @break
                            @case('paid')
                                <input type="text" class="form-control bg-success-subtle text-success" value="Payé" disabled>
                                @break
                            @case('cancelled')
                                <input type="text" class="form-control bg-danger-subtle text-danger" value="Annulé" disabled>
                                @break
                            @default
                                <input type="text" class="form-control" value="{{ $order->payment_status }}" disabled>
                        @endswitch
                    </div>

                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Statut de la commande:</label>
                        @switch($order->statut)
                            @case('success')
                                <input type="text" class="form-control bg-success-subtle text-success" value="Succès" disabled>
                                @break
                            @case('failure')
                                <input type="text" class="form-control bg-danger-subtle text-danger" value="Échec" disabled>
                                @break
                            @default
                                <input type="text" class="form-control" value="{{ $order->statut }}" disabled>
                        @endswitch
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <h5 class="card-header">Informations financières et statuts</h5>
                <hr class="m-0 p-0">
                <div class="card-body">
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Montant total de la commande:</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ number_format($order->amount_total, 0, ',', ' ') }} FCFA" disabled>
                    </div>

                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Montant déjà payé:</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ number_format($order->amount_paid, 0, ',', ' ') }} FCFA" disabled>
                    </div>

                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Montant restant à payer:</label>
                        @php
                            $remaining = $order->amount_total - $order->amount_paid;
                        @endphp
                        <input id="defaultInput" class="form-control" type="text" value="{{ number_format($remaining, 0, ',', ' ') }} FCFA" disabled>
                    </div>

                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Date limite de paiement:</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ mb_convert_case(\Carbon\Carbon::parse($order->due_date)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}" disabled>
                    </div>

                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Date de paiement complet:</label>
                        @if($order->paid_at)
                        <input id="defaultInput" class="form-control" type="text" value="{{ mb_convert_case(\Carbon\Carbon::parse($order->paid_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}" disabled>
                        @else
                        <input id="defaultInput" class="form-control" type="text" value="Non payé intégralement" disabled>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Créé le:</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ mb_convert_case(\Carbon\Carbon::parse($order->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}" disabled>
                    </div>

                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Dernière modification:</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ mb_convert_case(\Carbon\Carbon::parse($order->updated_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}" disabled>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- / Content -->
@endsection()