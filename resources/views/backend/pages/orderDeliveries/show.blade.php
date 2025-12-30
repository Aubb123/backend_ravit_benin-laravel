@extends('backend/layouts/app')

@section('title')
    Détails de la livraison #{{ $orderDeliverie->numero }}
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    
    {{-- En-tête avec titre et actions --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1">
                                <i class="ri-truck-line me-2"></i>
                                Livraison N° {{ $orderDeliverie->numero }}
                            </h4>
                            <p class="text-muted mb-0">
                                Code: <span class="badge bg-label-info">{{ $orderDeliverie->code }}</span>
                                @if($orderDeliverie->order)
                                    | Commande: 
                                    <a href="{{ route('backend.orders.show', $orderDeliverie->order->token) }}" class="text-decoration-none">
                                        <span class="badge bg-label-primary">{{ $orderDeliverie->order->token }}</span>
                                    </a>
                                @endif
                            </p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('backend.orderDeliveries.index') }}" class="btn btn-secondary">
                                <i class="ri-arrow-left-line me-1"></i>Retour à la liste
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- Colonne gauche: Informations principales --}}
        <div class="col-md-8">
            
            {{-- Produits à livrer --}}
            @if($orderDeliverie->order->order_contents)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ri-package-line me-2"></i>Produits à livrer
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        $productsToDeliver = unserialize($orderDeliverie->order->order_contents);
                    @endphp
                    
                    @if(is_array($productsToDeliver) && !empty($productsToDeliver))
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th width="5%">#</th>
                                        <th>Produit</th>
                                        <th width="15%">Prix unitaire</th>
                                        <th width="10%">Quantité</th>
                                        <th width="10%">Produit frais</th>
                                        <th width="15%">Sous-total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($productsToDeliver as $index => $item)
                                        @if(isset($item['productData']))
                                            @php $product = $item['productData']; @endphp
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>
                                                    <div class="d-flex flex-column">
                                                        <strong>{{ $product['name'] ?? 'N/A' }}</strong>
                                                    </div>
                                                </td>
                                                <td>{{ number_format($product['sale_price'] ?? 0, 0, ',', ' ') }} FCFA</td>
                                                <td>
                                                    <span class="badge bg-primary fs-6">{{ $item['quantity'] ?? 0 }}</span>
                                                </td>
                                                <td>
                                                    @if(isset($product['is_perishable']) && $product['is_perishable'])
                                                        <span class="badge bg-warning">
                                                            <i class="ri-time-line me-1"></i>Oui
                                                        </span>
                                                    @else
                                                        <span class="badge bg-success">
                                                            <i class="ri-check-line me-1"></i>Non
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <strong class="text-primary">{{ number_format($item['subtotal'] ?? 0, 0, ',', ' ') }} FCFA</strong>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <th colspan="5" class="text-end">Total produits :</th>
                                        <th class="text-primary">
                                            @php
                                                $totalProducts = collect($productsToDeliver)->sum('subtotal'); 
                                            @endphp
                                            {{ number_format($totalProducts, 0, ',', ' ') }} FCFA
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-warning d-flex align-items-center">
                            <i class="ri-alert-line me-2"></i>
                            <div>Aucun produit à livrer ou format non reconnu.</div>
                        </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- Autres informations de livraison --}}
            @if($orderDeliverie->other_info)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ri-information-line me-2"></i>Informations complémentaires
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        $otherInfo = unserialize($orderDeliverie->other_info);
                    @endphp
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span class="fw-medium">Arrondissement:</span>
                                <span>{{ $otherInfo['name'] ?? 'N/A' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between py-2 border-bottom">
                                <span class="fw-medium">Prix de livraison:</span>
                                <span class="text-primary fw-bold">{{ number_format($otherInfo['delivery_amount'] ?? 0, 0, ',', ' ') }} FCFA</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Formulaire de mise à jour du statut --}}
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ri-refresh-line me-2"></i>Modifier le statut de livraison
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('backend.orderDeliveries.updateStatus', $orderDeliverie->token) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="order_status" class="form-label">Nouveau statut</label>
                                    <select name="order_status" id="order_status" class="form-select" required>
                                        <option value="">Sélectionner un statut</option>
                                        <option value="pending" {{ $orderDeliverie->order_status == 'pending' ? 'selected' : '' }}>
                                            🟡 En attente
                                        </option>
                                        <option value="processing_in_progress" {{ $orderDeliverie->order_status == 'processing_in_progress' ? 'selected' : '' }}>
                                            🔵 Traitement en cours
                                        </option>
                                        <option value="processing_completed" {{ $orderDeliverie->order_status == 'processing_completed' ? 'selected' : '' }}>
                                            🟣 Traitement terminé
                                        </option>
                                        <option value="delivery_in_progress" {{ $orderDeliverie->order_status == 'delivery_in_progress' ? 'selected' : '' }}>
                                            🚚 Livraison en cours
                                        </option>
                                        <option value="delivered" {{ $orderDeliverie->order_status == 'delivered' ? 'selected' : '' }}>
                                            ✅ Livré
                                        </option>
                                        {{--<option value="cancel" {{ $orderDeliverie->order_status == 'cancel' ? 'selected' : '' }}>
                                            ❌ Annulé
                                        </option>--}}
                                    </select>
                                    @error('order_status')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i>Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Colonne droite: Détails de la livraison --}}
        <div class="col-md-4">
            
            {{-- Informations générales --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="ri-file-list-line me-2"></i>Informations générales
                    </h6>
                </div>
                <div class="card-body">
                    <div class="info-item mb-3">
                        <label class="form-label small text-muted mb-1">Code de livraison</label>
                        <div class="fw-medium">{{ $orderDeliverie->code }}</div>
                    </div>

                    <div class="info-item mb-3">
                        <label class="form-label small text-muted mb-1">Commande associée</label>
                        <div>
                            @if($orderDeliverie->order)
                                <a href="{{ route('backend.orders.show', $orderDeliverie->order->token) }}" class="text-decoration-none">
                                    <span class="badge bg-label-primary">{{ $orderDeliverie->order->token }}</span>
                                </a>
                            @else
                                <span class="text-danger">Commande supprimée (ID: {{ $orderDeliverie->order_id }})</span>
                            @endif
                        </div>
                    </div>

                    <div class="info-item mb-3">
                        <label class="form-label small text-muted mb-1">Numéro de livraison</label>
                        <div>
                            @if($orderDeliverie->numero == 1)
                                <span class="badge bg-primary">
                                    <i class="ri-number-1 me-1"></i>1ère livraison
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    <i class="ri-number-2 me-1"></i>2ème livraison
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="info-item mb-3">
                        <label class="form-label small text-muted mb-1">Type de livraison</label>
                        <div>
                            @if($orderDeliverie->delivery_type == 'home')
                                <span class="badge bg-label-success">
                                    <i class="ri-home-line me-1"></i>Livraison à domicile
                                </span>
                            @else
                                <span class="badge bg-label-warning">
                                    <i class="ri-store-line me-1"></i>Retrait en personne
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="info-item mb-3">
                        <label class="form-label small text-muted mb-1">Adresse de livraison</label>
                        <div class="small">{{ $orderDeliverie->delivery_address ?? 'Non spécifiée' }}</div>
                    </div>

                    <div class="info-item">
                        <label class="form-label small text-muted mb-1">Montant de la livraison</label>
                        <div>
                            @if($orderDeliverie->delivery_amount > 0)
                                <span class="fw-bold text-primary fs-6">
                                    {{ number_format($orderDeliverie->delivery_amount, 0, ',', ' ') }} FCFA
                                </span>
                            @else
                                <span class="badge bg-label-success">
                                    <i class="ri-gift-line me-1"></i>Gratuit
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Statuts et dates --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="ri-calendar-line me-2"></i>Statuts et dates
                    </h6>
                </div>
                <div class="card-body">
                    <div class="info-item mb-3">
                        <label class="form-label small text-muted mb-1">Statut actuel</label>
                        <div>
                            @switch($orderDeliverie->order_status)
                                @case('pending')
                                    <span class="badge bg-warning">
                                        <i class="ri-time-line me-1"></i>En attente
                                    </span>
                                    @break
                                @case('processing_in_progress')
                                    <span class="badge bg-info">
                                        <i class="ri-loader-4-line me-1"></i>Traitement en cours
                                    </span>
                                    @break
                                @case('processing_completed')
                                    <span class="badge bg-primary">
                                        <i class="ri-check-line me-1"></i>Traitement terminé
                                    </span>
                                    @break
                                @case('delivery_in_progress')
                                    <span class="badge bg-secondary">
                                        <i class="ri-truck-line me-1"></i>Livraison en cours
                                    </span>
                                    @break
                                @case('delivered')
                                    <span class="badge bg-success">
                                        <i class="ri-check-double-line me-1"></i>Livré
                                    </span>
                                    @break
                                @case('cancel')
                                    <span class="badge bg-danger">
                                        <i class="ri-close-line me-1"></i>Annulé
                                    </span>
                                    @break
                                @default
                                    <span class="badge bg-light text-dark">{{ $orderDeliverie->order_status }}</span>
                            @endswitch
                        </div>
                    </div>

                    <div class="info-item mb-3">
                        <label class="form-label small text-muted mb-1">1ère livraison prévue</label>
                        <div class="small">
                            {{ mb_convert_case(\Carbon\Carbon::parse($orderDeliverie->first_delivery_date)->locale(app()->getLocale())->isoFormat('D MMMM YYYY'), MB_CASE_TITLE, 'UTF-8') }}
                        </div>
                    </div>

                    <div class="info-item mb-3">
                        <label class="form-label small text-muted mb-1">2ème livraison prévue</label>
                        <div class="small">
                            {{ mb_convert_case(\Carbon\Carbon::parse($orderDeliverie->second_delivery_date)->locale(app()->getLocale())->isoFormat('D MMMM YYYY'), MB_CASE_TITLE, 'UTF-8') }}
                        </div>
                    </div>

                    <div class="info-item mb-3">
                        <label class="form-label small text-muted mb-1">Date choisie</label>
                        <div>
                            @if($orderDeliverie->delivery_date)
                                <span class="text-success small">
                                    <i class="ri-check-line me-1"></i>
                                    {{ mb_convert_case(\Carbon\Carbon::parse($orderDeliverie->delivery_date)->locale(app()->getLocale())->isoFormat('D MMMM YYYY'), MB_CASE_TITLE, 'UTF-8') }}
                                </span>
                            @else
                                <span class="text-warning small">
                                    <i class="ri-time-line me-1"></i>Pas encore livré
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="info-item mb-3">
                        <label class="form-label small text-muted mb-1">ID de transaction</label>
                        <div class="small font-monospace">{{ $orderDeliverie->transaction_id ? $orderDeliverie->transaction_id : 'Aucune transaction' }}</div>
                    </div>
                    <div class="info-item mb-3">
                        <label class="form-label small text-muted mb-1">Statut de la transaction</label>
                        <div class="small">
                            <span class="badge bg-label-info">{{ $orderDeliverie->transaction_status ? $orderDeliverie->transaction_status : 'Aucun statut' }}</span>
                        </div>
                    </div>

                    <hr class="my-3">

                    <div class="info-item mb-2">
                        <label class="form-label small text-muted mb-1">Créée le</label>
                        <div class="small">
                            {{ mb_convert_case(\Carbon\Carbon::parse($orderDeliverie->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY à HH:mm'), MB_CASE_TITLE, 'UTF-8') }}
                        </div>
                    </div>

                    <div class="info-item">
                        <label class="form-label small text-muted mb-1">Dernière modification</label>
                        <div class="small">
                            {{ mb_convert_case(\Carbon\Carbon::parse($orderDeliverie->updated_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY à HH:mm'), MB_CASE_TITLE, 'UTF-8') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
    <style>
    .info-item {
        border-bottom: 1px solid var(--bs-border-color-translucent);
        padding-bottom: 0.75rem;
    }
    .info-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    </style>
@endpush
@endsection