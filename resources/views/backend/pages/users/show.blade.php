@extends('backend/layouts/app')

@section('title')
    Profil de {{ $user->fullname }}
@endsection

@section("content")
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <!-- User Sidebar -->
        <div class="col-xl-3 col-lg-4 col-md-4 order-1 order-md-0">
            @include('backend/layouts/includes/users/backend-pages-users-show-aside')
        </div>
        <!--/ User Sidebar -->

        <!-- User Content -->
        <div class="col-xl-9 col-lg-8 col-md-8 order-0 order-md-1">
            <!-- User Card -->
            <div class="card mb-6">
                <div class="card-body pt-12">
                    <!-- En-tête du profil -->
                    <div class="user-avatar-section">
                        <div class="d-flex align-items-center flex-column">
                            @php
                                $imagePath = $user->path_img ?? pathDefaultUsers();
                                if(str_contains($imagePath, 'mobile')) {
                                    $imageUrl = get_mobileDomains() . getEnvFolder() . $imagePath;
                                } else {
                                    $imageUrl = asset(getEnvFolder() . $imagePath);
                                }
                            @endphp
                            <img height="150" width="150" style="border-radius: 100px; object-fit: cover;" 
                                 src="{{ $imageUrl }}" 
                                 alt="Photo de {{ $user->fullname }}"
                                 class="shadow-sm">
                            
                            <div class="user-info text-center mt-4">
                                <h5 class="mb-2">{{ $user->fullname }}</h5>
                                <span class="badge bg-label-success rounded-pill">{{ $user->role->label }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Informations du compte -->
                    <h5 class="pb-4 border-bottom mb-4 mt-6">Détails du compte</h5>

                    <div class="row">
                        <!-- ID du compte -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">ID du compte</label>
                            <input type="text" class="form-control" value="{{ $user->id }}" disabled>
                        </div>

                        <!-- Nom complet -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nom complet</label>
                            <input type="text" class="form-control" value="{{ $user->fullname }}" disabled>
                        </div>

                        <!-- Email -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="text" class="form-control" value="{{ $user->email }}" disabled>
                        </div>

                        <!-- Statut email -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Vérification email</label>
                            <input type="text" class="form-control" 
                                   value="{{ $user->email_verified_at ? 'Email vérifié ✓' : 'Non vérifié' }}" 
                                   disabled>
                        </div>

                        <!-- Téléphone -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Téléphone</label>
                            <input type="text" class="form-control" 
                                   value="{{ $user->phone ?? 'Non renseigné' }}" 
                                   disabled>
                        </div>

                        <!-- Sexe -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Sexe</label>
                            <input type="text" class="form-control" 
                                   value="{{ $user->sexe ? ucfirst($user->sexe) : 'Non renseigné' }}" 
                                   disabled>
                        </div>

                        <!-- État du compte -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">État du compte</label>
                            <div class="input-group">
                                <input type="text" class="form-control" 
                                       value="{{ $user->etat ? 'Compte actif' : 'Compte inactif' }}" 
                                       disabled>
                                <span class="input-group-text">
                                    <i class="ri-{{ $user->etat ? 'checkbox-circle-fill text-success' : 'close-circle-fill text-danger' }}"></i>
                                </span>
                            </div>
                        </div>

                        <!-- Rôle -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Rôle</label>
                            <a href="{{ route('backend.roles.show', $user->role->token) }}" class="text-decoration-none">
                                <input type="text" class="form-control cursor-pointer" 
                                       value="{{ $user->role->label }}" 
                                       style="cursor: pointer;">
                            </a>
                        </div>
                    </div>

                    <!-- Section Finances -->
                    <h5 class="pb-4 border-bottom mb-4 mt-5">Informations financières</h5>

                    <div class="row">
                        <!-- Solde principal -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Solde principal</label>
                            <div class="input-group">
                                <input type="text" class="form-control" 
                                       value="{{ number_format($user->balance, 0, ',', ' ') }}" 
                                       disabled>
                                <span class="input-group-text">FCFA</span>
                            </div>
                        </div>

                        <!-- Caution -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Solde de caution</label>
                            <div class="input-group">
                                <input type="text" class="form-control" 
                                       value="{{ number_format($user->caution_balance, 0, ',', ' ') }}" 
                                       disabled>
                                <span class="input-group-text">FCFA</span>
                            </div>
                        </div>

                        <!-- Points de récompense -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Points de récompense</label>
                            <div class="input-group">
                                <input type="text" class="form-control" 
                                       value="{{ number_format($user->reward_points, 0, ',', ' ') }}" 
                                       disabled>
                                <span class="input-group-text">pts</span>
                            </div>
                        </div>

                        <!-- FedaPay ID -->
                        @if($user->fedapay_customer_id)
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-semibold">ID Client FedaPay</label>
                            <input type="text" class="form-control" 
                                   value="{{ $user->fedapay_customer_id }}" 
                                   disabled>
                        </div>
                        @endif
                    </div>

                    <!-- Section Parrainage -->
                    @if($user->referral_code || $user->parrain)
                    <h5 class="pb-4 border-bottom mb-4 mt-5">Parrainage</h5>

                    <div class="row">
                        <!-- Code de parrainage -->
                        @if($user->referral_code)
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Code de parrainage</label>
                            <div class="input-group">
                                <input type="text" class="form-control" value="{{ $user->referral_code }}" id="referralCode"disabled>
                                <button class="btn btn-outline-secondary" type="button"  onclick="copyToClipboard('{{ $user->referral_code }}')">
                                    <i class="ri-file-copy-line"></i>
                                </button>
                            </div>
                        </div>
                        @endif

                        <!-- Parrain -->
                        @if($user->parrain)
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Parrainé par</label>
                            <a href="{{ route('backend.users.show', $user->parrain->token) }}" 
                               class="text-decoration-none">
                                <input type="text" class="form-control cursor-pointer" value="{{ $user->parrain->fullname }}" style="cursor: pointer;">
                            </a>
                        </div>
                        @endif
                    </div>
                    @endif

                    <!-- Dates -->
                    <h5 class="pb-4 border-bottom mb-4 mt-5">Historique</h5>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Ajouté le</label>
                            <input type="text" class="form-control" 
                                   value="{{ mb_convert_case(\Carbon\Carbon::parse($user->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}" 
                                   disabled>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Dernière modification</label>
                            <input type="text" class="form-control" 
                                   value="{{ mb_convert_case(\Carbon\Carbon::parse($user->updated_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}" 
                                   disabled>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="info-container mt-5">
                        <div class="d-flex justify-content-center gap-3">
                            <a href="{{ route('backend.users.edit', $user->token) }}" 
                               class="btn btn-primary waves-effect waves-light">
                                <i class="ri-pencil-line me-1"></i> Modifier
                            </a>
                            <!-- Bouton d'ajout de points -->
                            <a href="{{ route('backend.users.add-points', $user->token) }}" class="btn btn-success waves-effect waves-light">
                                <i class="ri-add-circle-line me-1"></i> Ajouter des points
                                <span class="badge bg-info">{{ $user->points }}</span>
                            </a>
                            {{--
                                <button type="button" 
                                        class="btn btn-outline-danger suspend-user waves-effect"
                                        onclick="confirmDelete('{{ $user->fullname }}')">
                                    <i class="ri-delete-bin-6-line me-1"></i> Supprimer
                                </button>
                            --}}
                        </div>
                    </div>
                </div>
            </div>
            <!-- /User Card -->

            <!-- Statistiques supplémentaires (optionnel) -->
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="ri-shopping-bag-3-line text-primary mb-2" style="font-size: 2rem;"></i>
                            <h4 class="mb-1">{{ $user->orders->count() }}</h4>
                            <p class="mb-0 text-muted">Commandes</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="ri-exchange-dollar-line text-success mb-2" style="font-size: 2rem;"></i>
                            <h4 class="mb-1">{{ $user->transactions->count() }}</h4>
                            <p class="mb-0 text-muted">Transactions</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <i class="ri-message-3-line text-info mb-2" style="font-size: 2rem;"></i>
                            <h4 class="mb-1">{{ $user->comments->count() + $user->replys->count() }}</h4>
                            <p class="mb-0 text-muted">Commentaires</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--/ User Content -->
    </div>
</div>
<!-- / Content -->

@push('scripts')
<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        // Vous pouvez ajouter une notification toast ici
        alert('Code copié dans le presse-papier !');
    });
}
</script>
@endpush
@endsection