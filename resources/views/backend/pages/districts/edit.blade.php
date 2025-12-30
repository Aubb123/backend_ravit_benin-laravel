@extends('backend/layouts/app')

@section('title')
    dashboard/districts/edit
@endsection()

@section("content")
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12 col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Modifier le district</h5>
                    <a href="{{ route('backend.districts.index') }}" class="btn btn-sm btn-secondary">
                        <i class="ri-arrow-left-line me-1"></i> Retour à la liste
                    </a>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('backend.districts.update', $district->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Nom du district -->
                            <div class="col-md-6 mb-4">
                                <label for="name" class="form-label">Nom du district <span class="text-danger">*</span></label>
                                <input  type="text"  class="form-control @error('name') is-invalid @enderror"  id="name"  name="name"  placeholder="Ex: Calavi, Akassato, Godomey..." value="{{ old('name', $district->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{--<!-- Municipalité -->
                            <div class="col-md-6 mb-4">
                                <label for="municipalitie_id" class="form-label">Municipalité <span class="text-danger">*</span></label>
                                <select  class="form-select @error('municipalitie_id') is-invalid @enderror"  id="municipalitie_id"  name="municipalitie_id" required>
                                    <option value="">Sélectionner une municipalité</option>
                                    @foreach($municipalities as $municipality)
                                        <option value="{{ $municipality->id }}" 
                                            {{ old('municipalitie_id', $district->municipalitie_id) == $municipality->id ? 'selected' : '' }}>
                                            {{ $municipality->name }} ({{ $municipality->department->name }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('municipalitie_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>--}}

                            <!-- Prix de livraison -->
                            <div class="col-md-6 mb-4">
                                <label for="delivery_amount" class="form-label">Prix de livraison (FCFA) <span class="text-danger">*</span></label>
                                <input  type="number"  class="form-control @error('delivery_amount') is-invalid @enderror"  id="delivery_amount"  name="delivery_amount"  placeholder="Ex: 500" value="{{ old('delivery_amount', $district->delivery_amount) }}" min="0" step="1" required>
                                @error('delivery_amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Montant en Francs CFA</small>
                            </div>

                            <!-- Statut -->
                            <div class="col-md-6 mb-4">
                                <label for="is_active" class="form-label">Statut <span class="text-danger">*</span></label>
                                <select  class="form-select @error('is_active') is-invalid @enderror"  id="is_active"  name="is_active" required>
                                    <option value="1" {{ old('is_active', $district->is_active) == 1 ? 'selected' : '' }}>Actif</option>
                                    <option value="0" {{ old('is_active', $district->is_active) == 0 ? 'selected' : '' }}>Inactif</option>
                                </select>
                                @error('is_active')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Les districts inactifs ne seront pas disponibles pour les livraisons</small>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Informations supplémentaires -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="alert alert-info">
                                    <strong><i class="ri-information-line me-1"></i> Créé le:</strong><br>
                                    {{ mb_convert_case(\Carbon\Carbon::parse($district->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="alert alert-info">
                                    <strong><i class="ri-time-line me-1"></i> Dernière modification:</strong><br>
                                    {{ mb_convert_case(\Carbon\Carbon::parse($district->updated_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}
                                </div>
                            </div>
                        </div>

                        <!-- Boutons d'action -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('backend.districts.index') }}" class="btn btn-label-secondary">
                                Annuler
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i>
                                Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- / Content -->
@endsection()