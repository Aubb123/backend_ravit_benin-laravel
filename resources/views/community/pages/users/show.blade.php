@extends('community/layouts/app')

@section('title')
dashboard/users/show
@endsection()

@section("content")
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <!-- User Sidebar -->
        <div class="col-xl-3 col-lg-4 col-md-4 order-1 order-md-0">
            <!-- Activity Timeline -->
            @include('community/layouts/includes/users/community-pages-users-show-aside')
            <!-- /Activity Timeline -->
        </div>
        <!--/ User Sidebar -->

        <!-- User Content -->
        <div class="col-xl-9 col-lg-8 col-md-8 order-0 order-md-1">
            <!-- User Card -->
            <div class="card mb-6">
                <div class="card-body pt-12">
                    <div class="user-avatar-section">
                        <div class=" d-flex align-items-center flex-column">
                                @if(str_contains($user->path_img, 'community'))
                                    <img height="150" width="150" style="border-radius: 100px;" src="{{ asset(getEnvFolder() . ($user->path_img ? $user->path_img : pathDefaultUsers()))}}" alt="{{ $user->path_img }}">
                                @elseif(str_contains($user->path_img, 'mobile'))
                                    <img height="150" width="150" style="border-radius: 100px;" src="{{ get_mobileDomains() . getEnvFolder() . ($user->path_img ? $user->path_img : pathDefaultUsers())}}" alt="{{ $user->path_img }}">
                                @else
                                    <img height="150" width="150" style="border-radius: 100px;" src="{{ asset(getEnvFolder() . ($user->path_img ? $user->path_img : pathDefaultUsers()))}}" alt="{{ $user->path_img }}">
                                @endif
                            <div class="user-info text-center">
                                <h5>{{$user->fullname}}</h5>
                                <span class="badge bg-label-success rounded-pill">{{$user->role->label}}</span>
                            </div>
                        </div>
                    </div>

                    <h5 class="pb-4 border-bottom mb-4">Détails du compte</h5>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="label" class="form-label">Id du compte:</label>
                                <input type="text" class="form-control" id="label" value="{{$user->id}}" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="label" class="form-label">Nom complet:</label>
                                <input type="text" class="form-control" id="label" value="{{$user->fullname}}" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="label" class="form-label">Email:</label>
                                <input type="text" class="form-control" name="label" id="label" value="{{$user->email}}" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="label" class="form-label">Email:</label>
                                @if($user->email_verified_at == null)
                                    <input type="text" class="form-control" name="label" id="label" value="Non vérifier" disabled>
                                @endif
                                @if($user->email_verified_at !== null)
                                    <input type="text" class="form-control" name="label" id="label" value="Email vérifier" disabled>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="label" class="form-label">Sexe:</label>
                                @if($user->sexe == 'homme')
                                    <input type="text" class="form-control" name="label" id="label" value="HOMME" disabled>
                                @endif
                                @if($user->sexe == 'femme')
                                    <input type="text" class="form-control" name="label" id="label" value="FEMME" disabled>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="label" class="form-label">État du compte:</label>
                                @if($user->etat == false)
                                    <input type="text" class="form-control" name="label" id="label" value="Compte inactif" disabled>
                                @endif
                                @if($user->etat == true)
                                    <input type="text" class="form-control" name="label" id="label" value="Compte actif" disabled>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="label" class="form-label">Rôle:</label>
                                <a href="#">
                                    <input type="text" class="form-control" name="label" id="label" value="{{$user->role->label}}" disabled>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="label" class="form-label">Ajouter le:</label>
                                <input type="text" class="form-control" name="label" id="label" value="{{ mb_convert_case(\Carbon\Carbon::parse($user->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="label" class="form-label">Dernière modification:</label>
                                <input type="text" class="form-control" name="label" id="label" value="{{ mb_convert_case(\Carbon\Carbon::parse($user->updated_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="info-container">
                        <div class="d-flex justify-content-center">
                            <!-- ... -->
                        </div>
                    </div>
                </div>
            </div>
            <!-- /User Card -->
        </div>
        <!--/ User Content -->
    </div>
</div>
<!-- / Content -->
@endsection()