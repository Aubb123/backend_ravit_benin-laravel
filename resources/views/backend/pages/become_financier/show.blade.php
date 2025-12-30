@extends('backend/layouts/app')

@section('title')
    Détails de la demande de financier
@endsection()

@section("content")
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12 col-lg-12 mb-3">

            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Détails de la demande de financier</h5>
                        <a href="{{ route('backend.become.financiers.index') }}" class="btn btn-sm btn-secondary">
                            <i class="ri-arrow-left-line me-1"></i> Retour à la liste
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="card academy-content shadow-none border">
                            <div class="card-body pt-3">
                                <div class="container">
                                    <h5>Demande de {{ $becomeFinancier->first_name }} {{ $becomeFinancier->last_name }}</h5>
                                    <hr class="my-4">

                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <h6 class="text-muted mb-2">Informations personnelles</h6>
                                            <p><strong>Nom complet:</strong> {{ $becomeFinancier->first_name }} {{ $becomeFinancier->last_name }}</p>
                                            <p><strong>Email:</strong> {{ $becomeFinancier->email }}</p>
                                            <p><strong>Téléphone:</strong> {{ $becomeFinancier->phone }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="text-muted mb-2">Informations financières</h6>
                                            <p><strong>Montant proposé:</strong> {{ number_format($becomeFinancier->proposed_amount, 2, ',', ' ') }} FCFA</p>
                                            <p><strong>Statut actuel:</strong> 
                                                @if($becomeFinancier->status == 'pending')
                                                    <span class="badge bg-warning">En attente</span>
                                                @elseif($becomeFinancier->status == 'approved')
                                                    <span class="badge bg-success">Approuvé</span>
                                                @else
                                                    <span class="badge bg-danger">Rejeté</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <hr class="my-4">

                                    <div class="mb-4">
                                        <h6 class="text-muted mb-2">Adresse</h6>
                                        <p>{{ $becomeFinancier->address }}</p>
                                    </div>

                                    @if($becomeFinancier->request_reason)
                                    <div class="mb-4">
                                        <h6 class="text-muted mb-2">Raison de la demande</h6>
                                        <p class="text-justify">{{ $becomeFinancier->request_reason }}</p>
                                    </div>
                                    @endif

                                    <hr class="my-4">

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Changement de statut -->
        <div class="col-md-6">
            <div class="card">
                <h5 class="card-header">Changer le statut de la demande</h5>
                <hr class="m-0 p-0">
                <div class="card-body">
                    <form method="POST" action="{{ route('backend.become.financiers.update', $becomeFinancier->token) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="status" class="form-label">Statut <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="">Sélectionner un statut</option>
                                <option value="pending" {{ $becomeFinancier->status == 'pending' ? 'selected' : '' }}>En attente</option>
                                <option value="approved" {{ $becomeFinancier->status == 'approved' ? 'selected' : '' }}>Approuvé</option>
                                <option value="rejected" {{ $becomeFinancier->status == 'rejected' ? 'selected' : '' }}>Rejeté</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="reset" class="btn btn-label-secondary">Annuler</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i> Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Autres informations -->
        <div class="col-md-6">
            <div class="card">
                <h5 class="card-header">Autres informations</h5>
                <hr class="m-0 p-0">
                <div class="card-body">
                    <div class="mb-4">
                        <label for="user" class="form-label">Utilisateur lié:</label>
                        <a href="{{ route('backend.users.show', $becomeFinancier->user->token) }}">
                            <input id="user" class="form-control" type="text" value="{{ $becomeFinancier->user->fullname }}">
                        </a>
                    </div>
                    <div class="mb-4">
                        <label for="created_at" class="form-label">Demande créée le:</label>
                        <input id="created_at" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($becomeFinancier->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                    <div class="mb-4">
                        <label for="updated_at" class="form-label">Dernière modification:</label>
                        <input id="updated_at" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($becomeFinancier->updated_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                    <div class="mb-4">
                        <label for="token" class="form-label">Token unique:</label>
                        <input id="token" class="form-control" type="text" value="{{ $becomeFinancier->token }}" disabled>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- / Content -->
@endsection()