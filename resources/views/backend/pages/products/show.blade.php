@extends('backend/layouts/app')

@section('title')
    dashboard/products/show
@endsection()

@section("content")
<!-- Content --> 
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12 col-lg-12 mb-3">
    
            @include('backend/layouts/includes/products/backend-pages-products-show-navbar')

            <div class="card">
                <div class="card-body">
                    <div class="card academy-content shadow-none border">
                        <div class="card-body pt-3">
                            <div class="container">
                                <h5>{{ $product->name }}</h5>
                                <hr class="my-4">
                                <div class="col-md">
                                    <div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
                                        <!-- INDICATORS -->
                                        <div class="carousel-indicators">
                                            @foreach($product->images as $index => $image)
                                                <button type="button" data-bs-target="#carouselExample" data-bs-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}" @if($index === 0) aria-current="true" @endif aria-label="Slide {{ $index + 1 }}"></button>
                                            @endforeach
                                        </div>

                                        <!-- IMAGES -->
                                        <div class="carousel-inner">
                                            @foreach($product->images as $index => $image)
                                                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                                    <img class="d-block" src="{{ asset(getEnvFolder() . $image->path_img) }}" alt="Image {{ $index + 1 }}">
                                                </div>
                                            @endforeach
                                        </div>

                                        <!-- CONTROLS -->
                                        <a class="carousel-control-prev" href="#carouselExample" role="button" data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                            <span class="visually-hidden">Précédent</span>
                                        </a>
                                        <a class="carousel-control-next" href="#carouselExample" role="button" data-bs-slide="next">
                                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                            <span class="visually-hidden">Suivant</span>
                                        </a>
                                    </div>
                                </div>
                                <hr class="my-4">
                                <p class="mb-4">
                                    {!! $product->description !!}
                                </p>
                                <div class="d-flex gap-2">
                                    <form method="POST" id="delete-form-{{$product->token}}" action="{{ route('backend.products.destroy', $product->token) }}">
                                        @csrf
                                        @method('delete')
                                        <a href="{{ route('backend.products.show', $product->token) }}" class="btn btn-sm btn-warning"><i class="icon-base ri ri-eye-line icon-12px me-1"></i></a>
                                        <a href="{{ route('backend.products.edit', $product->token) }}" class="btn btn-sm btn-success"><i class="icon-base ri ri-pencil-line icon-12px me-1"></i></a>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('{{$product->token}}', 'Êtes-vous sûr de vouloir supprimer ce produit ?')">
                                            <i class="icon-base ri ri-delete-bin-6-line icon-12px me-1"></i>
                                        </button>
                                    </form>
                                </div> <hr>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                @include('backend/layouts/includes/products/backend-pages-products-show-table_suppliers')
            </div>

            <!-- Listes des fournisseurs -->
            <div class="card mt-3">
                @include('backend/layouts/includes/suppliers/backend-pages-suppliers-index-table')
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <h5 class="card-header">Autres informations</h5>
                <hr class="m-0 p-0">
                <div class="card-body">
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Prix achat:</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ $product->purchase_price }} FCFA" disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Prix vente:</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ $product->sale_price }} FCFA" disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Auteur:</label>
                        <a href="{{ route('backend.users.show', $product->user->token) }}">
                            <input id="defaultInput" class="form-control" type="text" value="{{ $product->user->fullname }}">
                        </a>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Catégorie:</label>
                        <a href="{{ route('backend.categories.show', $product->categorie->token) }}">
                            <input id="defaultInput" class="form-control" type="text" value="{{ $product->categorie->name }}">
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
                        <label for="defaultInput" class="form-label">Produit frais ?</label>
                        @if($product->is_perishable == false)
                            <input type="text" class="form-control" name="label" id="label" value="NON" disabled>
                        @endif
                        @if($product->is_perishable == true)
                            <input type="text" class="form-control" name="label" id="label" value="OUI" disabled>
                        @endif
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Fournisseur(s):</label>
                        <a href="#">
                            <input id="defaultInput" class="form-control" type="text" value="{{$product->suppliers ? $product->suppliers->count() : 0}}" disabled>
                        </a>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Images(s):</label>
                        <a href="#">
                            <input id="defaultInput" class="form-control" type="text" value="{{$product->images ? $product->images->count() : 0}}" disabled>
                        </a>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Créer le:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($product->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Dernière modification:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($product->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- / Content -->
@endsection()