@extends('backend/layouts/app')

@section('title')
    dashboard/categories/show
@endsection()

@section("content")
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12 col-lg-12 mb-3">

            @include('backend/layouts/includes/categories/backend-pages-categories-show-navbar')

            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card academy-content shadow-none border">
                            <div class="card-body pt-3">
                                <div class="container">
                                    <h5>{{$categorie->name}}</h5>
                                    <hr class="my-4">
                                    <img src="{{ asset(getEnvFolder() . $categorie->path_img)}}" alt="" class="img-fluid mb-4">
                                    <hr class="my-4">
                                    <p class="mb-4">
                                        {!! $categorie->description !!}
                                    </p>
                                    <div class="">
                                        <form method="POST" id="delete-form-{{$categorie->token}}" action="{{ route('backend.categories.destroy', $categorie->token) }}">
                                            @csrf
                                            @method('delete')
                                            <a href="{{ route('backend.categories.show', $categorie->token) }}" class="btn btn-sm btn-warning"><i class="icon-base ri ri-eye-line icon-12px me-1"></i></a>
                                            <a href="{{ route('backend.categories.edit', $categorie->token) }}" class="btn btn-sm btn-success"><i class="icon-base ri ri-pencil-line icon-12px me-1"></i></a>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('{{$categorie->token}}', 'Êtes-vous sûr de vouloir supprimer cette catégories ?')">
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
        </div>

        <div class="col-md-6">
            <div class="card">
                <h5 class="card-header">Autres informations</h5>
                <hr class="m-0 p-0">
                <div class="card-body">
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Nom:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ $categorie->name }}"
                            disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Blog(s):</label>
                        <a href="{{ route('backend.categories.blogs', $categorie->token) }}">
                            <input id="defaultInput" class="form-control" type="text" value="{{ $categorie->blogs->count() }} Blog(s)">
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
                        <label for="defaultInput" class="form-label">Créer le:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($categorie->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Dernière modification:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($categorie->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- / Content -->
@endsection()