@extends('backend/layouts/app')

@section('title')
    dashboard/transactions/show
@endsection()

@section("content")
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <h5 class="card-header">Détails de la transaction: <b>Type: <span class="text-primary">{{ $transaction->transaction_type }}</span></b> </h5>
                <hr class="m-0 p-0">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label for="defaultInput" class="form-label">Auteur:</label>
                                <a href="{{ route('backend.users.show', $transaction->user->token) }}">
                                    <input id="defaultInput" class="form-control" type="text" value="{{$transaction->user->fullname}}" >
                                </a>
                            </div>
                            <div class="mb-4">
                                <label for="defaultInput" class="form-label">Commande:</label>
                                <a href="{{ route('backend.orders.show', $transaction->order ? $transaction->order->token : 'null') }}">
                                    <input id="defaultInput" class="form-control" type="text" value="{{$transaction->order ? $transaction->order->token : 'Aucun achat'}}" >
                                </a>
                            </div>
                            <div class="mb-4">
                                <label for="defaultInput" class="form-label">Méthode de paiement utilisé:</label>
                                <a href="{{ route('backend.payment_methods.show', $transaction->paymentMethod->token) }}">
                                    <input id="defaultInput" class="form-control" type="text" value="{{ $transaction->paymentMethod->name }}" >
                                </a>
                            </div>
                            <div class="mb-4">
                                <label for="defaultInput" class="form-label">Id transaction:</label>
                                <input id="defaultInput" class="form-control" type="text" value="{{ $transaction->transaction_id }}" disabled>
                            </div>
                            <div class="mb-4">
                                <label for="defaultInput" class="form-label">Statut transaction:</label>
                                <input id="defaultInput" class="form-control" type="text" value="{{ $transaction->transaction_status }}" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label for="defaultInput" class="form-label">Montant de la transaction:</label>
                                <input id="defaultInput" class="form-control" type="text" value="{{ $transaction->amount }} FCFA" disabled>
                            </div>
                            <div class="mb-4">
                                <label for="defaultInput" class="form-label">Numéro utlisé pour la transaction:</label>
                                <input id="defaultInput" class="form-control" type="text" value="{{$transaction->transaction_number ? $transaction->transaction_number : 'Pas de Numéro'}}" disabled>
                            </div>
                            <div class="mb-4">
                                <label for="defaultInput" class="form-label">État de la transaction:</label>
                                @if($transaction->etat == false)
                                    <input type="text" class="form-control" name="label" id="label" value="Échecs" disabled>
                                @endif
                                @if($transaction->etat == true)
                                    <input type="text" class="form-control" name="label" id="label" value="Succès" disabled>
                                @endif
                            </div>
                            <div class="mb-4">
                                <label for="defaultInput" class="form-label">Créer le:</label>
                                <input id="defaultInput" class="form-control" type="text" value="{{ mb_convert_case(\Carbon\Carbon::parse($transaction->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}" disabled>
                            </div>
                            <div class="mb-4">
                                <label for="defaultInput" class="form-label">Dernière modification:</label>
                                <input id="defaultInput" class="form-control" type="text" value="{{ mb_convert_case(\Carbon\Carbon::parse($transaction->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>
<!-- / Content -->
@endsection()