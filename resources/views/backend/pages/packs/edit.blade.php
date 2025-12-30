@extends('backend/layouts/app')

@section('title')
    dashboard/packs/edit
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
                                            <span class="bs-stepper-title">Détails pack</span>
                                            <span class="bs-stepper-subtitle">Setup Détails pack</span>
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
                                            <span class="bs-stepper-title">Sélect produit</span>
                                            <span class="bs-stepper-subtitle">Add produit pack</span>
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
                                            <span class="bs-stepper-title">Image du pack</span>
                                            <span class="bs-stepper-subtitle">Add Image du pack</span>
                                        </span>
                                    </span>
                                </button>
                            </div>
                        </div>
                        <div class="bs-stepper-content">
                            <form action="{{ route('backend.packs.update', $pack->token) }}" method="POST" enctype="multipart/form-data" >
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
                                
                                <!-- Infos pack -->
                                <div id="account-details" class="content active dstepper-block">
                                    <div class="content-header mb-4">
                                        <h6 class="mb-0">Infos pack</h6>
                                        <small>Entrer ici les infos pack.</small>
                                    </div>
                                    <div class="row g-5">
                                        <div class="col-md-6">   
                                            <div class="form-floating form-floating-outline mb-6">
                                                <input class="form-control" id="name" name="name" type="text" placeholder="Pack célibataire - Mixte, Pack célibataire - Halal etc..." value="{{ old('name', $pack->name) }}" required>
                                                <label for="name">Nom du pack</label>
                                                @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">   
                                            <div class="form-floating form-floating-outline mb-6">
                                                <select class="form-control" name="etat" id="etat" required>
                                                    <option selected></option>
                                                    <option class="text-secondary" value="0" {{ old('etat', $pack->etat) == '0' ? 'selected' : '' }}>Pack indisponible</option>
                                                    <option class="text-secondary" value="1" {{ old('etat', $pack->etat) == '1' ? 'selected' : '' }}>Pack disponible</option>
                                                </select>                                        
                                                <label for="etat">État du pack</label>
                                                @error('etat') <div class="text-danger">{{ $message }}</div> @enderror
                                            </div>
                                        </div>

                                        <div class="col-md-12">  
                                            <div class="form-floating form-floating-outline mb-6">
                                                <textarea class="form-control" name="description" id="description" cols="30" rows="10" required></textarea>
                                                <label for="description">Description du pack</label>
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

                                <!-- Infos produit -->
                                <div id="personal-info" class="content">
                                    <div class="content-header mb-4">
                                        <h6 class="mb-0">Select produit</h6>
                                        <small>Entrer ici les produits.</small>
                                    </div>
                                    <div class="row g-5">
                                        <div id="supplier-price-wrapper">
                                            @foreach($pack->products as $index => $prd)
                                            <div class="row supplier-price-group mb-4">
                                                <div class="col-sm-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <select class="form-control" name="product_token[]" required>
                                                            <option selected></option>
                                                            @foreach($products as $product)
                                                                <option class="text-secondary" value="{{ $product->token }}" {{ $product->token == $prd->token ? 'selected' : '' }}>
                                                                    {{ $product->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <label for="product_token">Produit</label>
                                                        @error('product_token.0') <div class="text-danger">{{ $message }}</div> @enderror
                                                    </div>
                                                </div>

                                                <div class="col-sm-5">
                                                    <div class="form-floating form-floating-outline">
                                                        <input class="form-control" name="qty[]" type="number" placeholder="2, 2, 3" value="{{ $prd->pivot->qty }}" required>
                                                        <label for="qty.0">Quantité</label>
                                                        @error('qty.0') <div class="text-danger">{{ $message }}</div> @enderror
                                                    </div>
                                                </div>

                                                <div class="col-sm-1 d-flex align-items-center">
                                                    <button type="button" class="btn btn-danger btn-sm remove-btn" {{ $index == 0 ? 'style=display:none;' : '' }}>X</button>
                                                </div>

                                                <div class="col-sm-1 d-flex align-items-center">
                                                    <button type="button" class="btn btn-danger btn-sm remove-btn" style="display: none;">X</button>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>

                                        <button type="button" id="add-supplier-price" class="btn btn-primary mb-3">+ Ajouter un produit</button>
                                        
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

                                <!-- Images packs -->
                                <div id="social-links" class="content">
                                    <div class="content-header mb-4">
                                        <h6 class="mb-0">Images packs</h6>
                                        <small>Entrer les images du packs.</small>
                                    </div>
                                    <div class="row g-5">

                                        <div class="col-sm-12">
                                            <div class="form-floating form-floating-outline mb-6">
                                                <h4>Images existantes</h4>
                                                <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 15px;">
                                                    @foreach($pack->images as $image)
                                                        <div style="position: relative;">
                                                            <img src="{{ asset(getEnvFolder() . $image->path_img )}}" alt="Image" style="height: 100px; object-fit: cover; border: 1px solid #ccc; border-radius: 5px;">
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            <h4>Changer d'image</h4>
                                            <div class="form-floating form-floating-outline mb-6">
                                                <input type="file" name="path_img[]" id="path_img" accept="image/png, image/jpg" class="form-control" multiple>
                                                <label for="path_img">Images du pack (max 6 images) :</label>
                                                @error('path_img') <div class="text-danger">{{ $message }}</div> @enderror
                                                
                                                <!-- Aperçu des images -->
                                                <div id="preview" style="margin-top: 10px; display: flex; gap: 10px; flex-wrap: wrap;"></div>
                                                <div>
                                                    <img id="previewImg" src="#" alt="Aperçu de l'image" style="display: none; max-height: 80px; border: 1px solid #ddd; padding: 4px; border-radius: 4px;" />
                                                </div>
                                            </div>
                                        </div>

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
        var initialContent = "{!! addslashes($pack->description) !!}";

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