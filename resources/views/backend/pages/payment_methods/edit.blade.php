@extends('backend/layouts/app')

@section('title')
    dashboard/payment_methods/edit
@endsection()

@section("content")
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row g-6">
            <!-- Gamification Card -->
            <div class="col-md-12 col-xxl-12">
                <div class="card">
                    <h5 class="card-header">Formulaire de modification</h5> <hr class="m-0 p-0">
                    <div class="card-body demo-vertical-spacing demo-only-element">
                        <form action="{{ route('backend.payment_methods.update', $payment_method->token) }}" method="POST" enctype="multipart/form-data" >
                            @csrf
                            @method('put')
                            <div class="row">
                                <div class="col-md-6">   
                                    <div class="form-floating form-floating-outline mb-6">
                                        <input class="form-control" id="name" type="text" value="{{ old('name', $payment_method->name) }}" disabled>
                                        <label for="name">Nom de la méthode</label>
                                    </div>
                                </div>
                                <div class="col-md-6">   
                                    <div class="form-floating form-floating-outline mb-6">
                                        <select class="form-control" name="is_active" id="is_active" required>
                                            <option selected></option>
                                            <option class="text-secondary" value="0" {{ old('is_active', $payment_method->is_active) == '0' ? 'selected' : '' }}>Inactif</option>
                                            <option class="text-secondary" value="1" {{ old('is_active', $payment_method->is_active) == '1' ? 'selected' : '' }}>Actif</option>
                                        </select>                                        
                                        <label for="is_active">Active ?</label>
                                        @error('is_active') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="form-floating form-floating-outline mb-6">
                                    <textarea class="form-control" name="description" id="description" cols="30" rows="10" style="height: 250px;" required>{{$payment_method->description}}</textarea>
                                    <label for="description">Description de la méthode</label>
                                    @error('description') <div class="text-danger">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="row justify-content-end">
                                <div class="col-sm-12">
                                    <button type="submit" class="btn btn-primary waves-effect waves-light">Sauvegarder</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!--/ Gamification Card -->
        </div>
    </div>
    <!-- / Content -->
@endsection()