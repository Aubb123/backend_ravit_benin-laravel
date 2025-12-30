@extends('backend/layouts/app')

@section('title')
    dashboard/withdrawals/show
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
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5>Détails du retrait</h5>
                                        <div class="d-flex align-items-center gap-2">
                                            @switch($withdrawal->status)
                                                @case('send')
                                                    <span class="badge bg-info fs-6">Envoyé</span>
                                                    @break
                                                @case('accept')
                                                    <span class="badge bg-success fs-6">Accepté</span>
                                                    @break
                                                @case('rejected')
                                                    <span class="badge bg-danger fs-6">Rejeté</span>
                                                    @break
                                                @case('processing_completed')
                                                    <span class="badge bg-success fs-6">Traitement terminé</span>
                                                    @break
                                            @endswitch
                                        </div>
                                    </div>
                                    <hr class="my-4">

                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <h6 class="text-muted">Montant demandé:</h6>
                                            <p class="fw-bold text-danger fs-5">
                                                - {{ number_format($withdrawal->amount, 0, ',', ' ') }} FCFA
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="text-muted">Méthode de paiement:</h6>
                                            <p>
                                                @if($withdrawal->payment_method)
                                                    <span class="badge bg-label-info fs-6">
                                                        {{ $withdrawal->payment_method->name }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">Non spécifiée</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <div class="row mb-4">
                                        <div class="col-md-6">
                                            <h6 class="text-muted">Source des fonds:</h6>
                                            <p>
                                                @if($withdrawal->from == 'pay')
                                                    <span class="badge bg-info">Compte principal</span>
                                                @elseif($withdrawal->from == 'caution')
                                                    <span class="badge bg-warning">Caution</span>
                                                @endif
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="text-muted">Numéro de téléphone:</h6>
                                            <p class="fw-bold text-primary">{{ $withdrawal->number_phone }}</p>
                                        </div>
                                    </div>

                                    @if($withdrawal->answer_admins)
                                        <div class="row mb-4">
                                            <div class="col-md-12">
                                                <h6 class="text-muted">Réponse de l'administrateur:</h6>
                                                <div class="alert alert-info">
                                                    <i class="ri-message-2-line me-2"></i>
                                                    {{ $withdrawal->answer_admins }}
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="d-flex gap-2">
                                        <a href="{{ route('backend.withdrawals.index') }}" class="btn btn-sm btn-secondary">
                                            <i class="icon-base ri ri-arrow-left-line icon-12px me-1"></i>Retour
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

        <!-- Informations utilisateur -->
        <div class="col-md-6">
            <div class="card">
                <h5 class="card-header">Informations utilisateur</h5>
                <hr class="m-0 p-0">
                <div class="card-body">
                    <div class="mb-4">
                        <label for="user_name" class="form-label">Nom complet:</label>
                        <a href="{{ route('backend.users.show', $withdrawal->user->token) }}">
                            <input id="user_name" class="form-control" type="text" 
                                   value="{{ $withdrawal->user->fullname ?? $withdrawal->user->name }}" disabled>
                        </a>
                    </div>
                    <div class="mb-4">
                        <label for="user_email" class="form-label">Email:</label>
                        <input id="user_email" class="form-control" type="email" 
                               value="{{ $withdrawal->user->email }}" disabled>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informations de suivi -->
        <div class="col-md-6">
            <div class="card">
                <h5 class="card-header">Informations de suivi</h5>
                <hr class="m-0 p-0">
                <div class="card-body">
                    <div class="mb-4">
                        <label for="created_at" class="form-label">Demande créée le:</label>
                        <input id="created_at" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($withdrawal->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                    <div class="mb-4">
                        <label for="updated_at" class="form-label">Dernière modification:</label>
                        <input id="updated_at" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($withdrawal->updated_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulaire de réponse administrateur -->
        @if(in_array($withdrawal->status, ['send', 'accept']))
            <div class="col-12 mt-4">
                <div class="card">
                    <h5 class="card-header">
                        <i class="ri-admin-line me-2"></i>
                        Action administrative
                    </h5>
                    <hr class="m-0 p-0">
                    <div class="card-body">
                        <form method="POST" action="{{ route('backend.withdrawals.update', $withdrawal->token) }}" id="admin-response-form">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Nouveau statut </label>
                                        <select class="form-select" name="status" id="status" required>
                                            <option value="">-- Choisir une action --</option>
                                            {{--<option {{ old('status', $withdrawal->status) === 'accept' ? 'selected' : '' }} value="accept">Accepter la demande</option>--}}
                                            <option {{ old('status', $withdrawal->status) === 'rejected' ? 'selected' : '' }} value="rejected">Rejeter la demande</option>
                                            <option {{ old('status', $withdrawal->status) === 'processing_completed' ? 'selected' : '' }} value="processing_completed">Dépot éffectué</option>
                                        </select>
                                        @error('status') <div class="text-danger">{{ $message }} </div> @enderror
                                    </div> 
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="answer_admins" class="form-label">
                                    Message/Réponse administrateur
                                </label>
                                <textarea class="form-control" name="answer_admins" id="answer_admins" rows="4" placeholder="Entrez votre réponse">{{ old('answer_admins', $withdrawal->answer_admins) }}</textarea>
                                @error('answer_admins') <div class="text-danger">{{ $message }} </div> @enderror
                                <div class="form-text"> Cette réponse sera visible par l'utilisateur </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-secondary" onclick="resetForm()">
                                    <i class="ri-refresh-line me-1"></i>Réinitialiser
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="ri-send-plane-line me-1"></i>Soumettre la réponse
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
<!-- / Content -->

<script>
    function resetForm() {
        document.getElementById('admin-response-form').reset();
    }
    
    function confirmDelete(token, message) {
        if (confirm(message)) {
            document.getElementById('delete-form-' + token).submit();
        }
    }

    // Validation côté client
    document.getElementById('admin-response-form')?.addEventListener('submit', function(e) {
        const status = document.getElementById('status').value;
        const message = document.getElementById('answer_admins').value.trim();
        
        if (!status) {
            e.preventDefault();
            alert('Veuillez sélectionner un statut.');
            return;
        }
        
        if (status === 'rejected' && !message) {
            e.preventDefault();
            alert('Une réponse est obligatoire lors du rejet d\'une demande.');
            return;
        }
    });
</script>
@endsection()