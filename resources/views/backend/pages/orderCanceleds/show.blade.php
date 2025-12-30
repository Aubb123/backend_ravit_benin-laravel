@extends('backend/layouts/app')

@section('title')
    dashboard/order-canceleds/show
@endsection()

@section("content")
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12 col-lg-12 mb-3">

            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card academy-content shadow-none border">
                            <div class="card-body pt-3">
                                <div class="container">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h5>Annulation de commande #{{ $orderCanceled->id }}</h5>
                                            <div class="d-flex gap-2 mt-2">
                                                @switch($orderCanceled->type)
                                                    @case('client')
                                                        <span class="badge bg-info fs-6">Annulation Client</span>
                                                        @break
                                                    @case('admin')
                                                        <span class="badge bg-warning fs-6">Annulation Admin</span>
                                                        @break
                                                    @case('auto')
                                                        <span class="badge bg-secondary fs-6">Annulation Automatique</span>
                                                        @break
                                                    @case('system')
                                                        <span class="badge bg-dark fs-6">Annulation Système</span>
                                                        @break
                                                    @default
                                                        <span class="badge bg-light text-dark fs-6">{{ ucfirst($orderCanceled->type) }}</span>
                                                @endswitch

                                                @if($orderCanceled->details && isset($orderCanceled->details['status']))
                                                    @switch($orderCanceled->details['status'])
                                                        @case('pending')
                                                            <span class="badge bg-warning fs-6">En attente</span>
                                                            @break
                                                        @case('processed')
                                                            <span class="badge bg-success fs-6">Traité</span>
                                                            @break
                                                        @case('rejected')
                                                            <span class="badge bg-danger fs-6">Rejeté</span>
                                                            @break
                                                        @default
                                                            <span class="badge bg-info fs-6">{{ ucfirst($orderCanceled->details['status']) }}</span>
                                                    @endswitch
                                                @endif
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <h4 class="text-danger mb-1">{{ number_format($orderCanceled->amount, 0, ',', ' ') }} FCFA</h4>
                                            <small class="text-muted">Montant remboursé</small>
                                        </div>
                                    </div>
                                    <hr class="my-4">

                                    <h6 class="mb-3">Description de l'annulation</h6>
                                    <div class="alert alert-light border">
                                        <p class="mb-0">
                                            {!! nl2br(e($orderCanceled->description)) !!}
                                        </p>
                                    </div>

                                    @if($orderCanceled->details)
                                        <h6 class="mb-3 mt-4">Détails supplémentaires</h6>
                                        <div class="alert alert-info">
                                            <div class="row">
                                                @php
                                                    $details = is_string($orderCanceled->details) ? json_decode($orderCanceled->details, true) : $orderCanceled->details;
                                                @endphp
                                                
                                                    <div class="col-md-6 mb-2">
                                                        <strong>Coût produit frais:</strong>
                                                        <span class="ms-2">
                                                            @if($details['perishable_cost'])
                                                                {{ number_format($details['perishable_cost'], 0, ',', ' ') }} FCFA
                                                            @else
                                                                <span class="text-muted">Non applicable</span>
                                                            @endif
                                                        </span>
                                                    </div>
                                                    <div class="col-md-6 mb-2">
                                                        <strong>Prix de la livraison:</strong>
                                                        <span class="ms-2">
                                                            @if($details['delivery_loss'])
                                                                {{ number_format($details['delivery_loss'], 0, ',', ' ') }} FCFA
                                                            @else
                                                                <span class="text-muted">Gratuit</span>
                                                            @endif
                                                        </span>
                                                    </div>
                                                    <div class="col-md-6 mb-2">
                                                        <strong>Montant remboursé:</strong>
                                                        <span class="ms-2">
                                                            <span class="text-success fw-bold">{{ number_format($details['refunded_amount'], 0, ',', ' ') }} FCFA</span>
                                                        </span>
                                                    </div>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="d-flex gap-2 mt-4">
                                        <a href="{{ route('backend.orders.orderCanceleds', $orderCanceled->order->token) }}" class="btn btn-sm btn-secondary">
                                            <i class="icon-base ri ri-arrow-left-line icon-12px me-1"></i>Retour à la liste
                                        </a>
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
                <h5 class="card-header">Informations sur l'annulation</h5>
                <hr class="m-0 p-0">
                <div class="card-body">
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Type d'annulation:</label>
                        <input type="text" class="form-control" value="{{ ucfirst($orderCanceled->type) }}" disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Utilisateur concerné:</label>
                        <a href="{{ route('backend.users.show', $orderCanceled->user->token) }}">
                            <input id="defaultInput" class="form-control" type="text" value="{{ $orderCanceled->user->fullname }}">
                        </a>
                    </div>
                    @if($orderCanceled->order)
                        <div class="mb-4">
                            <label for="defaultInput" class="form-label">Commande associée:</label>
                            <a href="{{ route('backend.orders.show', $orderCanceled->order->token) }}">
                                <input class="form-control" type="text" value="Commande {{ $orderCanceled->order->token }}">
                            </a>
                        </div>
                    @endif
                    @if($orderCanceled->orderDeliverie)
                        <div class="mb-4">
                            <label for="defaultInput" class="form-label">Livraison associée:</label>
                            <a href="{{ route('backend.orderDeliveries.show', $orderCanceled->orderDeliverie->token) }}">
                                <input class="form-control" type="text" value="Livraison {{ $orderCanceled->orderDeliverie->numero }}">
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <h5 class="card-header">Informations temporelles</h5>
                <hr class="m-0 p-0">
                <div class="card-body">
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Annulé le:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($orderCanceled->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Dernière modification:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($orderCanceled->updated_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                    @if($orderCanceled->details && isset($orderCanceled->details['refunded_at']))
                        <div class="mb-4">
                            <label for="defaultInput" class="form-label">Remboursé le:</label>
                            <input class="form-control" type="text"
                                value="{{ mb_convert_case(\Carbon\Carbon::parse($orderCanceled->details['refunded_at'])->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                                disabled>
                        </div>
                    @endif
                    @if($orderCanceled->details && isset($orderCanceled->details['refund_amount']))
                        <div class="mb-4">
                            <label for="defaultInput" class="form-label">Montant effectivement remboursé:</label>
                            <input class="form-control text-success fw-bold" type="text"
                                value="{{ number_format($orderCanceled->details['refund_amount'], 0, ',', ' ') }} FCFA"
                                disabled>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        @if($orderCanceled->order)
            <div class="col-12 mt-4">
                <div class="card">
                    <h5 class="card-header">Informations de la commande originale</h5>
                    <hr class="m-0 p-0">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Token commande:</label>
                                    <input class="form-control" type="text" value="{{ $orderCanceled->order->token }}" disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Montant total:</label>
                                    <input class="form-control" type="text" value="{{ number_format($orderCanceled->order->amount_total ?? 0, 0, ',', ' ') }} FCFA" disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Montant remboursé:</label>
                                    <input class="form-control" type="text" value="{{ number_format($orderCanceled->order->amount_refunded ?? 0, 0, ',', ' ') }} FCFA" disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">Statut paiement:</label>
                                    <input class="form-control" type="text" value="{{ ucfirst($orderCanceled->order->payment_status ?? 'N/A') }}" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
<!-- / Content -->

<script>
function confirmDelete(id, message) {
    if (confirm(message)) {
        document.getElementById('delete-form-' + id).submit();
    }
}
</script>
@endsection()