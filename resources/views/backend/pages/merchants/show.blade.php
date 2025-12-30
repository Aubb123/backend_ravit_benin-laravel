@extends('backend/layouts/app')

@section('title')
    détails de la demande de marchand - dashboard
@endsection()

@section("content")
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">

    <div class="row g-4">
        <!-- Contenu principal -->
        <div class="col-xl-8 col-lg-7">
            <!-- Détails de la demande -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <!-- En-tête avec statut -->
                    <div class="mb-4 text-center">
                        <div class="mb-3">
                            @php
                                $statusConfig = [
                                    'pending' => ['icon' => 'clock', 'color' => 'warning', 'text' => 'En attente'],
                                    'approved' => ['icon' => 'check-circle', 'color' => 'success', 'text' => 'Approuvée'],
                                    'rejected' => ['icon' => 'times-circle', 'color' => 'danger', 'text' => 'Rejetée'],
                                ];
                                $config = $statusConfig[$merchantApplication->status] ?? $statusConfig['pending'];
                            @endphp
                            <span class="badge bg-{{ $config['color'] }} px-4 py-3 rounded-pill fs-5">
                                <i class="fas fa-{{ $config['icon'] }} me-2"></i>
                                {{ $config['text'] }}
                            </span>
                        </div>
                        <h2 class="fw-bold text-dark mb-1">Demande marchand #{{ $merchantApplication->id }}</h2>
                        <p class="text-muted mb-3">Token: <code>{{ $merchantApplication->token }}</code></p>
                    </div>

                    <!-- Informations personnelles -->
                    <div class="mb-4">
                        <h6 class="fw-bold text-dark mb-3 d-flex align-items-center">
                            <i class="fas fa-user me-2 text-primary"></i>
                            Informations personnelles
                        </h6>
                        <div class="bg-light rounded-3 p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small text-muted mb-1">
                                        <i class="fas fa-user me-1"></i>Nom complet
                                    </label>
                                    <p class="mb-0 fw-semibold">{{ $merchantApplication->first_name }} {{ $merchantApplication->last_name }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-muted mb-1">
                                        <i class="fas fa-envelope me-1"></i>Email
                                    </label>
                                    <p class="mb-0 fw-semibold">{{ $merchantApplication->email }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-muted mb-1">
                                        <i class="fas fa-phone me-1"></i>Téléphone
                                    </label>
                                    <p class="mb-0 fw-semibold">{{ $merchantApplication->phone }}</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-muted mb-1">
                                        <i class="fas fa-map-marker-alt me-1"></i>Adresse
                                    </label>
                                    <p class="mb-0 fw-semibold">{{ $merchantApplication->address }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informations commerciales -->
                    <div class="mb-4">
                        <h6 class="fw-bold text-dark mb-3 d-flex align-items-center">
                            <i class="fas fa-store me-2 text-primary"></i>
                            Informations commerciales
                        </h6>
                        <div class="bg-light rounded-3 p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small text-muted mb-1">
                                        <i class="fas fa-building me-1"></i>Nom de l'entreprise
                                    </label>
                                    <p class="mb-0 fw-semibold">{{ $merchantApplication->business_name }}</p>
                                </div>
                                @if($merchantApplication->years_experience)
                                <div class="col-md-6">
                                    <label class="form-label small text-muted mb-1">
                                        <i class="fas fa-briefcase me-1"></i>Années d'expérience
                                    </label>
                                    <p class="mb-0 fw-semibold">{{ $merchantApplication->years_experience }} ans</p>
                                </div>
                                @endif
                                @if($merchantApplication->business_address)
                                <div class="col-12">
                                    <label class="form-label small text-muted mb-1">
                                        <i class="fas fa-map-marker-alt me-1"></i>Adresse commerciale
                                    </label>
                                    <p class="mb-0 fw-semibold">{{ $merchantApplication->business_address }}</p>
                                </div>
                                @endif
                                <div class="col-12">
                                    <label class="form-label small text-muted mb-1">
                                        <i class="fas fa-align-left me-1"></i>Description de l'activité
                                    </label>
                                    <p class="mb-0" style="white-space: pre-line; line-height: 1.8;">{{ $merchantApplication->business_description }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Produits proposés -->
                    <div class="mb-4">
                        <h6 class="fw-bold text-dark mb-3 d-flex align-items-center">
                            <i class="fas fa-box-open me-2 text-primary"></i>
                            Produits proposés ({{ $merchantApplication->products->count() }})
                        </h6>
                        @if($merchantApplication->products->isEmpty())
                            <div class="alert alert-info border-0">
                                <i class="fas fa-info-circle me-2"></i>
                                Aucun produit n'a encore été ajouté à cette demande.
                            </div>
                        @else
                            <div class="row g-3">
                                @foreach($merchantApplication->products as $product)
                                    <div class="col-md-6">
                                        <div class="card h-100 border">
                                            {{--<img src="{{ asset(getEnvFolder() . $product->path_img) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 180px; object-fit: cover;">--}}
                                            <div class="card-body">
                                                <h6 class="card-title fw-bold">{{ $product->name }}</h6>
                                                <p class="card-text text-muted small mb-0">
                                                    {{ Str::limit($product->description, 80) }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Informations de révision (si déjà traité) -->
                    @if(in_array($merchantApplication->status, ['approved', 'rejected']) && $merchantApplication->reviewed_by)
                    <div class="mb-4">
                        <h6 class="fw-bold text-dark mb-3 d-flex align-items-center">
                            <i class="fas fa-clipboard-check me-2 text-{{ $config['color'] }}"></i>
                            Informations de révision
                        </h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="bg-light rounded-3 p-3">
                                    <label class="form-label small text-muted mb-1">
                                        <i class="fas fa-user-shield me-1"></i>Traité par
                                    </label>
                                    <p class="mb-0 fw-semibold">
                                        {{ $merchantApplication->reviewer->name }}
                                        <small class="text-muted d-block">{{ $merchantApplication->reviewer->email }}</small>
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="bg-light rounded-3 p-3">
                                    <label class="form-label small text-muted mb-1">
                                        <i class="fas fa-calendar-check me-1"></i>Date de traitement
                                    </label>
                                    <p class="mb-0 fw-semibold">
                                        {{ \Carbon\Carbon::parse($merchantApplication->updated_at)->locale('fr')->isoFormat('D MMMM YYYY') }}
                                        <small class="text-muted d-block">{{ \Carbon\Carbon::parse($merchantApplication->updated_at)->diffForHumans() }}</small>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notes administrateur -->
                    @if($merchantApplication->admin_notes)
                    <div class="mb-4">
                        <h6 class="fw-bold text-dark mb-3 d-flex align-items-center">
                            <i class="fas fa-comment-dots me-2 text-info"></i>
                            Notes administrateur
                        </h6>
                        <div class="alert alert-info border-0 shadow-sm">
                            <p class="mb-0" style="white-space: pre-line; line-height: 1.8;">{{ $merchantApplication->admin_notes }}</p>
                        </div>
                    </div>
                    @endif

                    <!-- Raison du rejet -->
                    @if($merchantApplication->rejection_reason)
                    <div class="mb-4">
                        <h6 class="fw-bold text-dark mb-3 d-flex align-items-center">
                            <i class="fas fa-exclamation-triangle me-2 text-danger"></i>
                            Raison du rejet
                        </h6>
                        <div class="alert alert-danger border-0 shadow-sm">
                            <p class="mb-0" style="white-space: pre-line; line-height: 1.8;">{{ $merchantApplication->rejection_reason }}</p>
                        </div>
                    </div>
                    @endif
                    @endif

                    <!-- Historique de dates -->
                    <div class="mb-4">
                        <h6 class="fw-bold text-dark mb-3 d-flex align-items-center">
                            <i class="fas fa-history me-2 text-primary"></i>
                            Historique
                        </h6>
                        <div class="bg-light rounded-3 p-3">
                            <div class="row g-2 small">
                                <div class="col-md-6">
                                    <i class="fas fa-clock text-muted me-1"></i>
                                    <strong>Créé le:</strong> {{ \Carbon\Carbon::parse($merchantApplication->created_at)->locale('fr')->isoFormat('D MMMM YYYY à HH:mm') }}
                                </div>
                                <div class="col-md-6">
                                    <i class="fas fa-sync text-muted me-1"></i>
                                    <strong>Mis à jour le:</strong> {{ \Carbon\Carbon::parse($merchantApplication->updated_at)->locale('fr')->isoFormat('D MMMM YYYY à HH:mm') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Formulaire de modification du statut (si déjà approuvé ou rejeté) -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body">
                    <h5 class="fw-bold text-dark mb-4 d-flex align-items-center">
                        <i class="fas fa-edit me-2 text-primary"></i>
                        Modifier les informations
                    </h5>

                    <form action="{{ route('backend.become.merchant.update', ['token' => $merchantApplication->token]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="status" class="form-label fw-semibold">
                                    <i class="fas fa-info-circle me-1"></i>Statut <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="pending" {{ $merchantApplication->status == 'pending' ? 'selected' : '' }}>En attente</option>
                                    <option value="approved" {{ $merchantApplication->status == 'approved' ? 'selected' : '' }}>Approuvée</option>
                                    <option value="rejected" {{ $merchantApplication->status == 'rejected' ? 'selected' : '' }}>Rejetée</option>
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label for="admin_notes_edit" class="form-label fw-semibold">
                                    <i class="fas fa-comment-dots me-1"></i>Notes administrateur
                                </label>
                                <textarea class="form-control" id="admin_notes_edit" name="admin_notes" rows="4" placeholder="Notes internes...">{{ old('admin_notes', $merchantApplication->admin_notes) }}</textarea>
                                <div class="form-text">Ces notes sont internes à l'administration</div>
                            </div>

                            <div class="col-md-12">
                                <label for="rejection_reason_edit" class="form-label fw-semibold">
                                    <i class="fas fa-exclamation-triangle me-1"></i>Raison du rejet
                                </label>
                                <textarea class="form-control" id="rejection_reason_edit" name="rejection_reason" rows="4" placeholder="Raison du rejet (si applicable)...">{{ old('rejection_reason', $merchantApplication->rejection_reason) }}</textarea>
                                <div class="form-text">Visible par le demandeur si le statut est "Rejetée"</div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>

        <!-- Sidebar -->
        <div class="col-xl-4 col-lg-5">
            <!-- Actions rapides -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="fw-bold text-dark mb-3">
                        <i class="fas fa-bolt me-2 text-warning"></i>
                        Actions rapides
                    </h6>
                    <div class="d-grid gap-2">
                        <a href="{{ route('backend.users.show', $merchantApplication->user->token) }}" 
                           class="btn btn-outline-primary">
                            <i class="fas fa-user me-2"></i>
                            Voir l'utilisateur
                        </a>
                        <a href="{{ route('backend.become.merchant.index') }}" 
                           class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i>
                            Retour à la liste
                        </a>
                    </div>
                </div>
            </div>

            <!-- Timeline du statut -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold text-dark mb-3">
                        <i class="fas fa-stream me-2 text-info"></i>
                        Timeline du processus
                    </h6>
                    <div class="timeline">
                        <!-- Soumission -->
                        <div class="timeline-item mb-3">
                            <div class="d-flex align-items-start">
                                <div class="bg-info rounded-circle p-2 me-3">
                                    <i class="fas fa-paper-plane text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-semibold mb-1">Demande créée</h6>
                                    <p class="small text-muted mb-0">
                                        {{ \Carbon\Carbon::parse($merchantApplication->created_at)->locale('fr')->isoFormat('D MMM YYYY à HH:mm') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Statut actuel -->
                        @if($merchantApplication->status == 'approved')
                        <div class="timeline-item">
                            <div class="d-flex align-items-start">
                                <div class="bg-success rounded-circle p-2 me-3">
                                    <i class="fas fa-check text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-semibold mb-1">Approuvée</h6>
                                    <p class="small text-muted mb-0">
                                        {{ \Carbon\Carbon::parse($merchantApplication->updated_at)->locale('fr')->isoFormat('D MMM YYYY à HH:mm') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        @elseif($merchantApplication->status == 'rejected')
                        <div class="timeline-item">
                            <div class="d-flex align-items-start">
                                <div class="bg-danger rounded-circle p-2 me-3">
                                    <i class="fas fa-times text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-semibold mb-1">Rejetée</h6>
                                    <p class="small text-muted mb-0">
                                        {{ \Carbon\Carbon::parse($merchantApplication->updated_at)->locale('fr')->isoFormat('D MMM YYYY à HH:mm') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        @else
                        <div class="timeline-item">
                            <div class="d-flex align-items-start">
                                <div class="bg-warning rounded-circle p-2 me-3">
                                    <i class="fas fa-clock text-white"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-semibold mb-1">En attente</h6>
                                    <p class="small text-muted mb-0">Action requise</p>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Statistiques -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body">
                    <h6 class="fw-bold text-dark mb-3">
                        <i class="fas fa-chart-bar me-2 text-success"></i>
                        Statistiques
                    </h6>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Produits</span>
                        <span class="badge bg-label-primary">{{ $merchantApplication->products->count() }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Conditions acceptées</span>
                        <span class="badge bg-label-{{ $merchantApplication->terms_accepted ? 'success' : 'danger' }}">
                            {{ $merchantApplication->terms_accepted ? 'Oui' : 'Non' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- / Content -->
@endsection