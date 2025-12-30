@extends('backend/layouts/app')

@section('title')
    dashboard/contacts/show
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
                                <h5>{{$contact->fullname}}</h5>
                                <hr class="my-6">
                                <p class="mb-6">
                                    {{$contact->message}}
                                </p>
                                <div class="">
                                    <form method="POST" id="delete-form-{{$contact->token}}" action="{{ route('backend.contacts.destroy', $contact->token) }}">
                                        @csrf
                                        @method('delete')
                                        <a href="{{ route('backend.contacts.show', $contact->token) }}" class="btn btn-sm btn-warning"><i class="icon-base ri ri-eye-line icon-12px me-1"></i></a>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('{{$contact->token}}', 'Êtes-vous sûr de vouloir supprimer ?')">
                                            <i class="icon-base ri ri-delete-bin-6-line icon-12px me-1"></i>
                                        </button>
                                    </form>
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
                        <label for="defaultInput" class="form-label">Email:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ $contact->email }}"
                            disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Numéro:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ $contact->phone }}"
                            disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Obget:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ $contact->objet->label }}"
                            disabled>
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
                        <label for="defaultInput" class="form-label">Compte:</label>
                        <a href="{{ route('backend.users.show', $contact->user ? $contact->user->token : 'pas de compte') }}">
                            <input id="defaultInput" class="form-control" type="text"
                                value="{{ $contact->user ? $contact->user->fullname : 'Pas de compte' }}">
                        </a>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Créer le:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($contact->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Dernière modification:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($contact->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- / Content -->
@endsection()