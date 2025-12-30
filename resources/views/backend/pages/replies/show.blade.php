@extends('backend/layouts/app')

@section('title')
    dashboard/replies/show
@endsection()

@section("content")
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <!-- Détails  -->
        <div class="col-12 col-lg-12 mb-3">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card academy-content shadow-none border">
                            <div class="card-body pt-3">
                                <div class="container">
                                    <div class="chat-history-body ps">
                                        <ul class="list-unstyled chat-history">
                                            <!-- Réponse   -->
                                            <li class="border border-4 border-dark p-3 chat-message mt-2 @if($replie->etat == false) bg-danger @endif">
                                                <div class="d-flex overflow-hidden">
                                                    <div class="user-avatar flex-shrink-0 me-4">
                                                        <div class="avatar avatar-sm">
                                                            @if(str_contains($replie->user->path_img, 'backend'))
                                                                <img style="width: 40px; height: 40px; border-radius: 100px;" src="{{ asset(getEnvFolder() . ($replie->user->path_img ? $replie->user->path_img : pathDefaultUsers()))}}" alt="{{ $replie->user->path_img }}">
                                                            @elseif(str_contains($replie->user->path_img, 'mobile'))
                                                                <img style="width: 40px; height: 40px; border-radius: 100px;" src="{{ get_mobileDomains() . getEnvFolder() . ($replie->user->path_img ? $replie->user->path_img : pathDefaultUsers())}}" alt="{{ $replie->user->path_img }}">
                                                            @else
                                                                <img style="width: 40px; height: 40px; border-radius: 100px;" src="{{ asset(getEnvFolder() . ($replie->user->path_img ? $replie->user->path_img : pathDefaultUsers()))}}" alt="{{ $replie->user->path_img }}">
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <div class="chat-message-wrapper flex-grow-1">
                                                        <span> Réponse de: <a class="text-primary text-primary" href="{{ route('backend.users.show', $replie->user->token) }}">{{$replie->user->fullname}}</a> à <a class="text-primary text-primary" href="{{ route('backend.users.show', $replie->comment->user->token) }}">{{$replie->comment->user->fullname}}</a></span>
                                                        <div class="chat-message-text">
                                                            <p class="mb-0">{{$replie->content}}</p>
                                                        </div>
                                                        <div class="text-body-secondary mt-1">
                                                            <small>{{ mb_convert_case(\Carbon\Carbon::parse($replie->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                        <div class="d-flex gap-2">
                                            <form method="POST" id="delete-form-{{$replie->token}}" action="{{ route('backend.replies.destroy', $replie->token) }}">
                                                @csrf
                                                @method('delete')
                                                <a href="{{ route('backend.replies.show', $replie->token) }}" class="btn btn-sm btn-warning"><i class="icon-base ri ri-eye-line icon-12px me-1"></i></a>
                                                <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('{{$replie->token}}', 'Êtes-vous sûr de vouloir supprimer cette réponse ?')">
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
        </div>
        <!-- Autres informations  -->
        <div class="col-md-6">
            <div class="card">
                <h5 class="card-header">Autres informations</h5>
                <hr class="m-0 p-0">
                <div class="card-body">
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">État de réponse:</label>
                        @if($replie->etat == false)
                            <input type="text" class="form-control" name="label" id="label" value="Réponse masqué" disabled>
                        @endif
                        @if($replie->etat == true)
                            <input type="text" class="form-control" name="label" id="label" value="Réponse public" disabled>
                        @endif
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Auteur:</label>
                        <a href="{{ route('backend.users.show', $replie->user->token) }}">
                            <input id="defaultInput" class="form-control" type="text" value="{{ $replie->user->fullname }}">
                        </a>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Commentaire:</label>
                            <a href="{{ route('backend.comments.show', $replie->comment ? $replie->comment->token : 'null') }}">
                                <input id="defaultInput" class="form-control" type="text" value="{{ Str::limit($replie->comment->content, 30) }}">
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
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($replie->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Dernière modification:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($replie->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                </div>
            </div>
        </div><hr>
        <!-- Formulaire de mise à jour de réponse -->
        <div class="col-md-6">
            <div class="card">
                <h5 class="card-header">Formulaire de modification</h5>
                <hr class="m-0 p-0">
                <div class="card-body">
                    <form action="{{ route('backend.replies.update', $replie->token) }}" method="POST" enctype="multipart/form-data" >
                        @csrf
                        @method('put')
                        <div class="row">
                            <div class="form-floating form-floating-outline mb-6">
                                <select class="form-control" name="etat" id="etat" required>
                                    <option value="0" {{ old('etat', $replie->etat) == 0 ? 'selected' : '' }}>Réponse masqué</option>
                                    <option value="1" {{ old('etat', $replie->etat) == 1 ? 'selected' : '' }}>Réponse public</option>
                                </select>
                                @error('etat') <div class="text-danger">{{ $message }}</div> @enderror
                                <label for="title">État de la réponse</label>
                                @error('etat') <div class="text-danger">{{ $message }}</div> @enderror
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
    </div>
</div>
<!-- / Content -->
@endsection()