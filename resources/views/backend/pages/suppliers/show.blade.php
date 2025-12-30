@extends('backend/layouts/app')

@section('title')
    dashboard/suppliers/show
@endsection()

@section("content")
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12 col-lg-12 mb-3">

            @include('backend/layouts/includes/suppliers/backend-pages-suppliers-show-navbar')

            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card academy-content shadow-none border">
                            <div class="card-body pt-3">
                                <div class="container">
                                    <h5>{{ $supplier->name }}</h5>
                                    <hr class="my-4">

                                    <p class="mb-4">
                                        {!! $supplier->notes !!}
                                    </p>

                                    <div class="d-flex gap-2">
                                        <form method="POST" id="delete-form-{{$supplier->token}}" action="{{ route('backend.suppliers.destroy', $supplier->token) }}">
                                            @csrf
                                            @method('delete')
                                            <a href="{{ route('backend.suppliers.show', $supplier->token) }}" class="btn btn-sm btn-warning"><i class="icon-base ri ri-eye-line icon-12px me-1"></i></a>
                                            <a href="{{ route('backend.suppliers.edit', $supplier->token) }}" class="btn btn-sm btn-success"><i class="icon-base ri ri-pencil-line icon-12px me-1"></i></a>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('{{$supplier->token}}', 'Êtes-vous sûr de vouloir supprimer ce fournisseur ?')">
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
                        <label for="defaultInput" class="form-label">Nom:</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ $supplier->name }}" disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Email:</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ $supplier->email }}" disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Numéros:</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ $supplier->phone }}" disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Adresse:</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ $supplier->address }}" disabled>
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
                        <label for="defaultInput" class="form-label">Produit(s):</label>
                        <a href="{{ route('backend.suppliers.products', $supplier->token) }}">
                            <input id="defaultInput" class="form-control" type="text" value="{{$supplier->products ? $supplier->products->count() : 0}}">
                        </a>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Créer le:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($supplier->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Dernière modification:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($supplier->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- / Content -->
@endsection()