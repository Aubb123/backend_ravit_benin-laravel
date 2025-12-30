@extends('backend/layouts/app')

@section('title')
    dashboard/rewards/show
@endsection()

@section("content")
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12 col-lg-12 mb-3">

            @include('backend/layouts/includes/rewards/backend-pages-rewards-show-navbar')

            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card academy-content shadow-none border">
                            <div class="card-body pt-3">
                                <div class="container">
                                    <h5>{{ $reward->label }}</h5>
                                    <hr class="my-4">

                                    <img src="{{ asset(getEnvFolder() . $reward->path_img) }}" alt="Image" class="img-fluid mb-4">

                                    <hr class="my-4">

                                    <p class="mb-4">
                                        {!! $reward->description !!}
                                    </p>

                                    <div class="d-flex gap-2">
                                        <form method="POST" id="delete-form-{{$reward->token}}" action="{{ route('backend.rewards.destroy', $reward->token) }}">
                                            @csrf
                                            @method('delete')
                                            <a href="{{ route('backend.rewards.show', $reward->token) }}" class="btn btn-sm btn-warning"><i class="icon-base ri ri-eye-line icon-12px me-1"></i></a>
                                            <a href="{{ route('backend.rewards.edit', $reward->token) }}" class="btn btn-sm btn-success"><i class="icon-base ri ri-pencil-line icon-12px me-1"></i></a>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('{{$reward->token}}', 'Êtes-vous sûr de vouloir supprimer ?')">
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
                        <label for="defaultInput" class="form-label">Condition (FCFA):</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ $reward->condition }}" disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">État:</label>
                        @if($reward->etat == false)
                            <input type="text" class="form-control" name="label" id="label" value="Indisponible" disabled>
                        @endif
                        @if($reward->etat == true)
                            <input type="text" class="form-control" name="label" id="label" value="Disponible" disabled>
                        @endif
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Réclamer:</label>
                        <a href="{{ route('backend.rewards.claims', $reward->token) }}">
                            <input id="defaultInput" class="form-control" type="text" value="{{ $reward->claims->count() }}">
                        </a>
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
                        <a href="{{ route('backend.users.show', $reward->user->token) }}">
                            <input id="defaultInput" class="form-control" type="text" value="{{ $reward->user->fullname }}">
                        </a>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Créer le:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($reward->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Dernière modification:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($reward->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- / Content -->
@endsection()