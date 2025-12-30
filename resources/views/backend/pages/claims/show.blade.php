@extends('backend/layouts/app')

@section('title')
    dashboard/claims/show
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
                                    <h5>{{ $claim->user->fullname }}</h5>
                                    <hr class="my-4">

                                    <h6>Réponse du bureau</h6>
                                    @if($claim->answerBureau)
                                        <p> {!! $claim->answerBureau !!} </p>
                                    @else
                                        <p class="mb-4 text-danger">Aucune réponse pour l'instant</p>
                                    @endif

                                    <div class="d-flex gap-2">
                                        <form method="POST" id="delete-form-{{$claim->token}}" action="{{ route('backend.claims.destroy', $claim->token) }}">
                                            @csrf
                                            @method('delete')
                                            <a href="{{ route('backend.claims.show', $claim->token) }}" class="btn btn-sm btn-warning"><i class="icon-base ri ri-eye-line icon-12px me-1"></i></a>
                                            <a href="{{ route('backend.claims.edit', $claim->token) }}" class="btn btn-sm btn-success"><i class="icon-base ri ri-pencil-line icon-12px me-1"></i></a>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('{{$claim->token}}', 'Êtes-vous sûr de vouloir supprimer ?')">
                                                <i class="icon-base ri ri-delete-bin-6-line icon-12px me-1"></i>
                                            </button>
                                        </form>
                                    </div> <hr>
                                </div>
                            </div>
                        </div>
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
                        <label for="defaultInput" class="form-label">Auteur:</label>
                        <a href="{{ route('backend.users.show', $claim->user->token) }}">
                            <input id="defaultInput" class="form-control" type="text" value="{{ $claim->user->fullname }}">
                        </a>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Récompense:</label>
                        <a href="{{ route('backend.rewards.show', $claim->reward->token) }}">
                            <input id="defaultInput" class="form-control" type="text" value="{{ $claim->reward->label }}">
                        </a>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Statut:</label>
                        @if($claim->status == 'rejected')
                            <input type="text" class="form-control" name="label" id="label" value="Rejeté" disabled>
                        @endif
                        @if($claim->status == 'sent')
                            <input type="text" class="form-control" name="label" id="label" value="Envoyé" disabled>
                        @endif
                        @if($claim->status == 'accepted')
                            <input type="text" class="form-control" name="label" id="label" value="Acepté" disabled>
                        @endif
                        @if($claim->status == 'completed')
                            <input type="text" class="form-control" name="label" id="label" value="Terminé" disabled>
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
                        <label for="defaultInput" class="form-label">Créer le:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($claim->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Dernière modification:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($claim->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- / Content -->
@endsection()