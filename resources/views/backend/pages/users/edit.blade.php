@extends('backend/layouts/app')

@section('title')
    dashboard/users/edit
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
                        <form action="{{ route('backend.users.update',$user->token) }}" method="POST">
                            @csrf
                            @method('put')
                            <div class="row">   
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline mb-6">
                                        <input class="form-control" id="fullname" name="fullname" placeholder="Ex: John DOE" value="{{ old('fullname', $user->fullname) }}" type="text" required>
                                        <label for="fullname">Nom complet</label>
                                        @error('fullname') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="form-floating form-floating-outline mb-6">
                                        <input class="form-control" id="email" name="email" placeholder="exemple@gmail.com" value="{{ old('email', $user->email) }}" type="email" required>
                                        <label for="email">Libellé</label>
                                        @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="form-floating form-floating-outline mb-6">
                                        <select class="form-control" name="sexe" id="sexe" required>
                                            <option selected></option>
                                            <option class="text-secondary" value="homme" {{ old('sexe', $user->sexe) == 'homme' ? 'selected' : '' }}>HOMME</option>
                                            <option class="text-secondary" value="femme" {{ old('sexe', $user->sexe) == 'femme' ? 'selected' : '' }}>FEMME</option>
                                        </select>                                        
                                        <label for="sexe">Sexe</label>
                                        @error('sexe') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="form-floating form-floating-outline mb-6">
                                        <select class="form-control" name="role_token" id="role_token" required>
                                            <option selected></option>
                                            @foreach($roles as $role)
                                                <option class="text-secondary" value="{{$role->token}}" {{ old('role_token', $user->role->token) == $role->token ? 'selected' : '' }}>{{$role->label}}</option>
                                            @endforeach
                                        </select>
                                        <label for="role_token">Role</label>
                                        @error('role_token') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline mb-6">
                                        <input class="form-control" id="password" name="password" placeholder="@2025Exemple" value="{{ old('password', '') }}" type="password">
                                        <label for="password">Mot de passe</label>
                                        @error('password') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="form-floating form-floating-outline mb-6">
                                        <input class="form-control" id="password_confirmation" name="password_confirmation" placeholder="@2025Exemple" value="{{ old('password_confirmation', '') }}" type="password">
                                        <label for="password_confirmation">Confirmer le mot de passe</label>
                                        @error('password_confirmation') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="form-floating form-floating-outline mb-6">
                                        <select class="form-control" name="etat" id="etat" required>
                                            <option selected></option>
                                            <option class="text-secondary" value="0" {{ old('etat', $user->etat) == '0' ? 'selected' : '' }}>Inactif</option>
                                            <option class="text-secondary" value="1" {{ old('etat', $user->etat) == '1' ? 'selected' : '' }}>Actif</option>
                                        </select>                                        
                                        <label for="etat">État du compte</label>
                                        @error('etat') <div class="text-danger">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="row justify-content-end">
                                        <div class="col-sm-12">
                                            <button type="submit" class="btn btn-primary waves-effect waves-light">Sauvegarder</button>
                                        </div>
                                    </div>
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

