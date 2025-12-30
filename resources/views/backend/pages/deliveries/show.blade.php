@extends('backend/layouts/app')

@section('title')
    dashboard/deliveries/show
@endsection()

@section("content")
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <h5 class="card-header">Autres informations</h5>
                <hr class="m-0 p-0">
                <div class="card-body">
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Auteur:</label>
                        <a href="{{ route('backend.users.show', $deliverie->user->token) }}">
                            <input id="defaultInput" class="form-control" type="text" value="{{ $deliverie->user->fullname }}">
                        </a>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Commande:</label>
                        <a href="{{ route('backend.orders.show', $deliverie->order->token) }}">
                            <input id="defaultInput" class="form-control" type="text" value="{{ $deliverie->order->token }}">
                        </a>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Statut de la livraison:</label>
                        @if($deliverie->status == 'pending')
                            <input type="text" class="form-control" name="label" id="label" value="En attente" disabled>
                        @endif
                        @if($deliverie->status == 'in_progress')
                            <input type="text" class="form-control" name="label" id="label" value="En cours" disabled>
                        @endif
                        @if($deliverie->status == 'delivered')
                            <input type="text" class="form-control" name="label" id="label" value="Livré" disabled>
                        @endif
                        @if($deliverie->status == 'failed')
                            <input type="text" class="form-control" name="label" id="label" value="Échecs" disabled>
                        @endif
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Début de la livraison:</label>
                        @if($deliverie->started_at)
                            <input id="defaultInput" class="form-control" type="text" value="{{ mb_convert_case(\Carbon\Carbon::parse($deliverie->started_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}" disabled>
                        @else
                            <input id="defaultInput" class="form-control" type="text" value="" disabled>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <h5 class="card-header">Autres informations</h5>
                <hr class="m-0 p-0">
                <div class="card-body">
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Date de livraison:</label>
                        @if($deliverie->delivered_at)
                            <input id="defaultInput" class="form-control" type="text" value="{{ mb_convert_case(\Carbon\Carbon::parse($deliverie->delivered_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}" disabled>
                        @else
                            <input id="defaultInput" class="form-control" type="text" value="" disabled>
                        @endif
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Créer le:</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ mb_convert_case(\Carbon\Carbon::parse($deliverie->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}" disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Dernière modification:</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ mb_convert_case(\Carbon\Carbon::parse($deliverie->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}" disabled>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mt-3">
            <div class="card">
                @include('backend/layouts/includes/deliveryConfirmations/backend-pages-deliveryConfirmations-index-table')
            </div>
        </div>

        <div class="col-md-6 mt-3">
            <div class="card">
                <h5 class="card-header">Formulaire de modification</h5> <hr class="m-0 p-0">
                <div class="card-body demo-vertical-spacing demo-only-element">
                    <form action="{{ route('backend.deliveries.update', $deliverie->token) }}" method="POST" enctype="multipart/form-data" >
                        @csrf
                        @method('put')
                        <div class="row">
                            <div class="col-md-12">   
                                <div class="form-floating form-floating-outline mb-6">
                                    <select class="form-control" name="status" id="status" required>
                                        <option class="text-secondary" value="pending" {{ old('status', $deliverie->status) == 'pending' ? 'selected' : '' }}>En attente</option>
                                        <option class="text-secondary" value="in_progress" {{ old('status', $deliverie->status) == 'in_progress' ? 'selected' : '' }}>En cours</option>
                                        <!-- <option class="text-secondary" value="delivered" {{ old('status', $deliverie->status) == 'delivered' ? 'selected' : '' }}>Livré</option> -->
                                        <option class="text-secondary" value="failed" {{ old('status', $deliverie->status) == 'failed' ? 'selected' : '' }}>Échecs</option>
                                    </select>                                        
                                    <label for="status">Statut de la livraison</label>
                                    @error('status') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row justify-content-end">
                            <div class="col-sm-12">
                                <button type="submit" class="btn btn-primary waves-effect waves-light">Sauvegarder</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- / Content -->
@endsection()