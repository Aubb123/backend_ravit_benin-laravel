@extends('backend/layouts/app')

@section('title')
    dashboard/products/edit
@endsection()

@section('style')
    <script src="{{ asset(getEnvFolder() . 'backend/summernote/jquery-3.5.1.min.js')}}"></script>
    <script src="{{ asset(getEnvFolder() . 'backend/summernote/popper.min.js')}}"></script>

    <script src="{{ asset(getEnvFolder() . 'backend/summernote/bootstrap.min.js')}}"></script>

    <link href="{{ asset(getEnvFolder() . 'backend/summernote/summernote-bs4.min.css')}}" rel="stylesheet">
    <script src="{{ asset(getEnvFolder() . 'backend/summernote/summernote-bs4.min.js')}}"></script>
@endsection

@section("content")
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row g-6">
            <div class="col-12 mb-6">
                <div class="card">
                    <h5 class="card-header">Formulaire de modification</h5> <hr class="m-0 p-0">
                    <!-- Gamification Card -->
                    <div class="bs-stepper wizard-numbered mt-2">
                        <div class="bs-stepper-header">
                            <div class="step active" data-target="#account-details">
                                <button type="button" class="step-trigger" aria-selected="true">
                                    <span class="bs-stepper-circle"><i class="icon-base ri ri-check-line"></i></span>
                                        <span class="bs-stepper-label">
                                            <span class="bs-stepper-number">01</span>
                                            <span class="d-flex flex-column gap-1 ms-2">
                                            <span class="bs-stepper-title">Détails produit</span>
                                            <span class="bs-stepper-subtitle">Setup Détails produit</span>
                                        </span>
                                    </span>
                                </button>
                            </div>
                            <div class="line"></div>
                            <div class="step" data-target="#personal-info">
                                <button type="button" class="step-trigger" aria-selected="false">
                                    <span class="bs-stepper-circle"><i class="icon-base ri ri-check-line"></i></span>
                                        <span class="bs-stepper-label">
                                            <span class="bs-stepper-number">02</span>
                                            <span class="d-flex flex-column gap-1 ms-2">
                                            <span class="bs-stepper-title">Infos fournisseur</span>
                                            <span class="bs-stepper-subtitle">Add Infos fournisseur</span>
                                        </span>
                                    </span>
                                </button>
                            </div>
                            <div class="line"></div>
                            <div class="step" data-target="#social-links">
                                <button type="button" class="step-trigger" aria-selected="false">
                                    <span class="bs-stepper-circle"><i class="icon-base ri ri-check-line"></i></span>
                                        <span class="bs-stepper-label">
                                            <span class="bs-stepper-number">03</span>
                                            <span class="d-flex flex-column gap-1 ms-2">
                                            <span class="bs-stepper-title">Image du produit</span>
                                            <span class="bs-stepper-subtitle">Add Image du produit</span>
                                        </span>
                                    </span>
                                </button>
                            </div>
                        </div>
                        <div class="bs-stepper-content">
                            <form action="{{ route('backend.products.update', $product->token) }}" method="POST" enctype="multipart/form-data" >
                                @csrf
                                @method('PUT')

                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <!-- Infos produit -->
                                <div id="account-details" class="content active dstepper-block">
                                    <div class="content-header mb-4">
                                        <h6 class="mb-0">Infos produit</h6>
                                        <small>Entrer ici les infos produit.</small>
                                    </div>
                                    <div class="row g-5">
                                        <div class="col-md-6">   
                                            <div class="form-floating form-floating-outline mb-6">
                                                <input class="form-control" id="name" name="name" type="text" placeholder="Riz parfumé 5kg, Huile végétale 1L, Farine de maïs 2kg etc..." value="{{ old('name', $product->name) }}" required>
                                                <label for="name">Nom du produit</label>
                                                @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                                            </div>
                                            <div class="form-floating form-floating-outline mb-6">
                                                <select class="form-control" name="categorie_token" id="categorie_token" required>
                                                    <option selected></option>
                                                    @foreach($categories as $categorie)
                                                        <option class="text-secondary" value="{{ $categorie->token }}" {{ old('categorie_token', $product->categorie->token) == $categorie->token ? 'selected' : '' }}>
                                                            {{ $categorie->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <label for="categorie_token">Catégorie</label>
                                                @error('categorie_token') <div class="text-danger">{{ $message }}</div> @enderror
                                            </div>
                                            <div class="form-floating form-floating-outline mb-6">
                                                <select class="form-control" name="is_perishable" id="is_perishable" required>
                                                    <option selected></option>
                                                    <option class="text-secondary" value="0" {{ old('is_perishable', $product->is_perishable) == '0' ? 'selected' : '' }}>NON</option>
                                                    <option class="text-secondary" value="1" {{ old('is_perishable', $product->is_perishable) == '1' ? 'selected' : '' }}>OUI</option>
                                                </select>                                        
                                                <label for="is_perishable">Produit frais ?</label>
                                                @error('is_perishable') <div class="text-danger">{{ $message }}</div> @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-6">   
                                            <div class="form-floating form-floating-outline mb-6">
                                                <input class="form-control" id="purchase_price" name="purchase_price" type="number" placeholder="Exemple: 2000,1000,3000 etc..." value="{{ old('purchase_price', $product->purchase_price) }}" required>
                                                <label for="label">Prix d'achat</label>
                                                @error('purchase_price') <div class="text-danger">{{ $message }}</div> @enderror
                                            </div> 

                                            <div class="form-floating form-floating-outline mb-6">
                                                <input class="form-control" id="sale_price" name="sale_price" type="number" placeholder="Exemple: 2000,1000,3000 etc..." value="{{ old('sale_price', $product->sale_price) }}" required>
                                                <label for="label">Prix de vente</label>
                                                @error('sale_price') <div class="text-danger">{{ $message }}</div> @enderror
                                            </div> 
                                        </div>

                                        <div class="col-md-12">   
                                            <div class="form-floating form-floating-outline mb-6">
                                                <textarea class="form-control" name="description" id="description" cols="30" rows="10" required></textarea>
                                                <label for="description">Description du produit</label>
                                                @error('description') <div class="text-danger">{{ $message }}</div> @enderror
                                            </div>
                                        </div>

                                        <!-- Boutton suivant || précédent  -->
                                        <div class="col-12 d-flex justify-content-between">
                                            <button type="button" class="btn btn-outline-secondary btn-prev waves-effect" disabled="">
                                                <i class="icon-base ri ri-arrow-left-line icon-sm me-sm-1 me-0"></i>
                                                <span class="align-middle d-sm-inline-block d-none">Précédent</span>
                                            </button>
                                            <button type="button" class="btn btn-primary btn-next waves-effect waves-light">
                                                <span class="align-middle d-sm-inline-block d-none me-sm-1">Suivant</span> 
                                                <i class="icon-base ri ri-arrow-right-line  icon-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Infos fournisseur -->
                                <div id="personal-info" class="content">
                                    <div class="content-header mb-4">
                                        <h6 class="mb-0">Infos fournisseur</h6>
                                        <small>Entrer ici les infos fournisseur.</small>
                                    </div>
                                    <div class="row g-5">
                                        <div id="supplier-price-wrapper">
                                            @foreach($product->suppliers as $index => $supplier)
                                            <div class="row supplier-price-group mb-4">
                                                <div class="col-sm-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <select class="form-control" name="supplier_token[]" required>
                                                            <option></option>
                                                            @foreach($suppliers as $s)
                                                            <option value="{{ $s->token }}" {{ $s->token == $supplier->token ? 'selected' : '' }}>
                                                                    {{ $s->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <label>Fournisseur</label>
                                                        @error('supplier_token.0') <div class="text-danger">{{ $message }}</div> @enderror
                                                    </div>
                                                </div>
 
                                                <div class="col-sm-5">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="number" name="unit_price[]" class="form-control"
                                                            value="{{ $supplier->pivot->unit_price }}" required>
                                                        <label>Prix unitaire</label>
                                                        @error('unit_price.0') <div class="text-danger">{{ $message }}</div> @enderror
                                                    </div>
                                                </div>

                                                <div class="col-sm-1 d-flex align-items-center">
                                                    <button type="button" class="btn btn-danger btn-sm remove-btn" {{ $index == 0 ? 'style=display:none;' : '' }}>X</button>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>

                                        <button type="button" id="add-supplier-price" class="btn btn-primary mb-3">+ Ajouter un fournisseur</button>

                                        <!-- Boutton suivant || précédent  -->
                                        <div class="col-12 d-flex justify-content-between">
                                            <button type="button" class="btn btn-outline-secondary btn-prev waves-effect">
                                                <i class="icon-base ri ri-arrow-left-line icon-sm me-sm-1 me-0"></i>
                                                <span class="align-middle d-sm-inline-block d-none">Précédent</span>
                                            </button>
                                            <button type="button" class="btn btn-primary btn-next waves-effect waves-light">
                                                <span class="align-middle d-sm-inline-block d-none me-sm-1">Suivant</span> 
                                                <i class="icon-base ri ri-arrow-right-line  icon-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Images produits -->
                                <div id="social-links" class="content">
                                    <div class="content-header mb-4">
                                        <h6 class="mb-0">Images produits</h6>
                                        <small>Entrer les images du produits.</small>
                                    </div>
                                    <div class="row g-5">

                                        <div class="col-sm-12">
                                            <div class="form-floating form-floating-outline mb-6">
                                                <h4>Images existantes</h4>
                                                <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 15px;">
                                                    @foreach($product->images as $image)
                                                        <div style="position: relative;">
                                                            <img src="{{ asset(getEnvFolder() . $image->path_img )}}" alt="Image" style="height: 100px; object-fit: cover; border: 1px solid #ccc; border-radius: 5px;">
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            <h4>Changer d'image</h4>
                                            <div class="form-floating form-floating-outline mb-6">
                                                <input type="file" name="path_img[]" id="path_img" accept="image/png, image/jpg" class="form-control" multiple>
                                                <label for="path_img">Images du produit (max 6 images) :</label>
                                                @error('path_img.0') <div class="text-danger">{{ $message }}</div> @enderror

                                                
                                                <!-- Aperçu des images -->
                                                <div id="preview" style="margin-top: 10px; display: flex; gap: 10px; flex-wrap: wrap;"></div>
                                                <div>
                                                    <img id="previewImg" src="#" alt="Aperçu de l'image" style="display: none; max-height: 80px; border: 1px solid #ddd; padding: 4px; border-radius: 4px;" />
                                                </div>
                                            </div>
                                        </div>

                                        @foreach ($errors->get('path_img.*') as $messages)
                                            @foreach ($messages as $msg)
                                                <div class="text-danger">{{ $msg }}</div>
                                            @endforeach
                                        @endforeach

                                        <div class="col-12 d-flex justify-content-between">
                                            <button type="button" class="btn btn-outline-secondary btn-prev waves-effect">
                                                <i class="icon-base ri ri-arrow-left-line icon-sm me-sm-1 me-0"></i>
                                                <span class="align-middle d-sm-inline-block d-none">Précédent</span>
                                            </button>
                                            <button class="btn btn-primary btn-submit" type="submit">Sauvegarder</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!--/ Gamification Card -->
                </div>
            </div>
        </div>
    </div>
    <!-- / Content -->
@endsection()

@section('summernote')
    @if(app()->getLocale() == 'fr')
        <script src="{{ asset(getEnvFolder() . 'backend/summernote/lang/summernote-fr-FR.js')}}"></script>
    @endif
    <script>
        var initialContent = "{!! addslashes($product->description) !!}";

        $('#description').summernote({
            tabsize: 2,
            height: 200,
            lang: 'fr-FR',
            toolbar: [
                ['history', ['undo', 'redo']],
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear', 'strikethrough', 'superscript', 'subscript']],
                ['fontname', ['fontname']],
                ['fontsize', ['fontsize']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['height', ['height']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']],
            ]
        });
        $('#description').summernote('code', initialContent);

        // Script pour afficher le bouton de chargement après soumission du formulaire
        document.getElementById('form').addEventListener('submit', function(e) {
            e.preventDefault();
            document.getElementById('formButton').style.display = 'none';
            document.getElementById('loader').style.display = 'block';
            this.submit();
        });
    </script>
@endsection()

@section('script')
    <!-- Script JS pour preview + validation du nombre -->
    <script>
        const input = document.getElementById('path_img');
        const preview = document.getElementById('preview');

        input.addEventListener('change', function () {
            preview.innerHTML = '';

            const files = Array.from(this.files);

            if (files.length > 6) {
                alert('Vous ne pouvez pas sélectionner plus de 6 images.');
                input.value = ''; // réinitialiser le champ
                return;
            }

            files.forEach(file => {
                const reader = new FileReader();

                reader.onload = function (e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.style.height = '100px';
                    img.style.objectFit = 'cover';
                    preview.appendChild(img);
                };

                reader.readAsDataURL(file);
            });
        });
    </script>

    <!-- JavaScript (ajout dynamique + suppression) -->
    <script>
        document.getElementById('add-supplier-price').addEventListener('click', function () {
            const wrapper = document.getElementById('supplier-price-wrapper');

            // Clone le premier groupe
            const firstGroup = wrapper.querySelector('.supplier-price-group');
            const newGroup = firstGroup.cloneNode(true);

            // Réinitialiser les valeurs des champs
            newGroup.querySelectorAll('select, input').forEach(input => input.value = '');

            // Afficher le bouton "retirer"
            newGroup.querySelector('.remove-btn').style.display = 'inline-block';

            wrapper.appendChild(newGroup);
        });

        // Délégation d’événement pour retirer un groupe
        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-btn')) {
                e.target.closest('.supplier-price-group').remove();
            }
        });
    </script>
@endsection()