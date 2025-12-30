@extends('backend/layouts/app')

@section('title')
    dashboard/comments/show
@endsection()

@section("content")
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <!-- Détails  -->
        <div class="col-12 col-lg-12 mb-3">

            @include('backend/layouts/includes/comments/backend-pages-comments-show-navbar')

            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card academy-content shadow-none border">
                            <div class="card-body pt-3">
                                <div class="container">
                                    <div class="chat-history-body ps">
                                        <ul class="list-unstyled chat-history">
                                            <!-- Commentaire   -->
                                            <li class="p-3 chat-message @if($comment->etat == false) bg-danger @endif">
                                                <div class="d-flex overflow-hidden">
                                                    <div class="user-avatar flex-shrink-0 me-4">
                                                        <div class="avatar avatar-sm">

                                                            @if(str_contains($comment->user->path_img, 'backend'))
                                                                <img style="width: 40px; height: 40px; border-radius: 100px;" src="{{ asset(getEnvFolder() . ($comment->user->path_img ? $comment->user->path_img : pathDefaultUsers()))}}" alt="{{ $comment->user->path_img }}">
                                                            @elseif(str_contains($comment->user->path_img, 'mobile'))
                                                                <img style="width: 40px; height: 40px; border-radius: 100px;" src="{{ get_mobileDomains() . getEnvFolder() . ($comment->user->path_img ? $comment->user->path_img : pathDefaultUsers())}}" alt="{{ $comment->user->path_img }}">
                                                            @else
                                                                <img style="width: 40px; height: 40px; border-radius: 100px;" src="{{ asset(getEnvFolder() . ($comment->user->path_img ? $comment->user->path_img : pathDefaultUsers()))}}" alt="{{ $comment->user->path_img }}">
                                                            @endif

                                                        </div>
                                                    </div>
                                                    <div class="chat-message-wrapper flex-grow-1">
                                                        <a class="text-primary text-primary" href="{{ route('backend.users.show', $comment->user->token) }}">{{$comment->user->fullname}}</a>
                                                        <div class="chat-message-text">
                                                            <p class="mb-0">{{$comment->content}}</p>
                                                        </div>
                                                        <div class="text-body-secondary mt-1">
                                                            <small>{{ mb_convert_case(\Carbon\Carbon::parse($comment->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                        <div class="d-flex gap-2">
                                            <form method="POST" id="delete-form-{{$comment->token}}" action="{{ route('backend.comments.destroy', $comment->token) }}">
                                                @csrf
                                                @method('delete')
                                                <a href="{{ route('backend.comments.show', $comment->token) }}" class="btn btn-sm btn-warning"><i class="icon-base ri ri-eye-line icon-12px me-1"></i></a>
                                                <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('{{$comment->token}}', 'Êtes-vous sûr de vouloir supprimer ce commentaire ?')">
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
                        <label for="defaultInput" class="form-label">État du commentaire:</label>
                        @if($comment->etat == false)
                            <input type="text" class="form-control" name="label" id="label" value="Commentaire masqué" disabled>
                        @endif
                        @if($comment->etat == true)
                            <input type="text" class="form-control" name="label" id="label" value="Commentaire public" disabled>
                        @endif
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Auteur:</label>
                        <a href="{{ route('backend.users.show', $comment->user->token) }}">
                            <input id="defaultInput" class="form-control" type="text" value="{{ $comment->user->fullname }}">
                        </a>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Blog:</label>
                        @if($comment->commentable_type == 'App\Models\Blog')
                            <a href="{{ route('backend.blogs.show', $comment->commentable ? $comment->commentable->token : 'null') }}">
                                <input id="defaultInput" class="form-control" type="text" value="{{ $comment->commentable->title }}">
                            </a>
                        @endif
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
                        <label for="defaultInput" class="form-label">Réponse(s):</label>
                        <a href="{{ route('backend.comments.replies', $comment->token) }}">
                            <input id="defaultInput" class="form-control" type="text" value="{{ $comment->replys->count() }} Réponse(s)" >
                        </a>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Créer le:</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ mb_convert_case(\Carbon\Carbon::parse($comment->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}" disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Dernière modification:</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ mb_convert_case(\Carbon\Carbon::parse($comment->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}" disabled>
                    </div>
                </div>
            </div>
        </div><hr>
        <!-- Formulaire de mise à jour de commentaire -->
        <div class="col-md-6">
            <div class="card">
                <h5 class="card-header">Formulaire de modification</h5>
                <hr class="m-0 p-0">
                <div class="card-body">
                    <form action="{{ route('backend.comments.update', $comment->token) }}" method="POST">
                        @csrf
                        @method('put')
                        <div class="row">
                            <div class="form-floating form-floating-outline mb-6">
                                <select class="form-control" name="etat" id="etat" required>
                                    <option value="0" {{ old('etat', $comment->etat) == 0 ? 'selected' : '' }}>Commentaire masqué</option>
                                    <option value="1" {{ old('etat', $comment->etat) == 1 ? 'selected' : '' }}>Commentaire public</option>
                                </select>
                                @error('etat') <div class="text-danger">{{ $message }}</div> @enderror
                                <label for="title">État du commentaire</label>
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