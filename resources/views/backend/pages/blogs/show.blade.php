@extends('backend/layouts/app')

@section('title')
    dashboard/blogs/show
@endsection()

@section("content")
<!-- Content -->
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12 col-lg-12 mb-3">

            @include('backend/layouts/includes/blogs/backend-pages-blogs-show-navbar')

            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card academy-content shadow-none border">
                            <div class="card-body pt-3">
                                <div class="container">
                                    <h5>{{ $blog->title }}</h5>
                                    <hr class="my-4">

                                    <img src="{{ asset(getEnvFolder() . $blog->path_img) }}" alt="Image du blog" class="img-fluid mb-4">

                                    <hr class="my-4">

                                    <p>
                                        @foreach($blog->tags as $tag)
                                            <a href="#">
                                                <span class="badge bg-primary m-1">
                                                    <i class="mdi mdi-circle-medium"></i> {{ $tag->name }}
                                                </span>
                                            </a>
                                        @endforeach
                                    </p>

                                    <p class="mb-4">
                                        {!! $blog->content !!}
                                    </p>

                                    <div class="d-flex gap-2">
                                        <form method="POST" id="delete-form-{{$blog->token}}" action="{{ route('backend.blogs.destroy', $blog->token) }}">
                                            @csrf
                                            @method('delete')
                                            <a href="{{ route('backend.blogs.show', $blog->token) }}" class="btn btn-sm btn-warning"><i class="icon-base ri ri-eye-line icon-12px me-1"></i></a>
                                            <a href="{{ route('backend.blogs.edit', $blog->token) }}" class="btn btn-sm btn-success"><i class="icon-base ri ri-pencil-line icon-12px me-1"></i></a>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('{{$blog->token}}', 'Êtes-vous sûr de vouloir supprimer ce blog ?')">
                                                <i class="icon-base ri ri-delete-bin-6-line icon-12px me-1"></i>
                                            </button>
                                        </form>
                                    </div> <hr>

                                    @include('backend/layouts/includes/blogs/backend-pages-blogs-show-section-comments')
        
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
                        <label for="defaultInput" class="form-label">Vue(s):</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ $blog->views }}" disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Temps de lecture:</label>
                        <input id="defaultInput" class="form-control" type="text" value="{{ $blog->time_read }} min(s)" disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">État du blog:</label>
                        @if($blog->etat == false)
                            <input type="text" class="form-control" name="label" id="label" value="Blog masqué" disabled>
                        @endif
                        @if($blog->etat == true)
                            <input type="text" class="form-control" name="label" id="label" value="Blog public" disabled>
                        @endif
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Commentaire(s):</label>
                        <a href="{{ route('backend.blogs.comments', $blog->token) }}">
                            <input id="defaultInput" class="form-control" type="text" value="{{$blog->comments ? $blog->comments->count() : 0}}">
                        </a>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Réponse(s):</label>
                        <a href="{{ route('backend.blogs.replies', $blog->token) }}">
                            <input id="defaultInput" class="form-control" type="text" value="{{ $blog->comments->sum(function ($comment) { return $comment->replys->count(); }) }}">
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
                        <label for="defaultInput" class="form-label">Catégorie:</label>
                        <a href="{{ route('backend.categories.show', $blog->categorie->token) }}">
                            <input id="defaultInput" class="form-control" type="text" value="{{ $blog->categorie->name }}">
                        </a>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Auteur:</label>
                        <a href="{{ route('backend.users.show', $blog->user->token) }}">
                            <input id="defaultInput" class="form-control" type="text" value="{{ $blog->user->fullname }}">
                        </a>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Créer le:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($blog->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                    <div class="mb-4">
                        <label for="defaultInput" class="form-label">Dernière modification:</label>
                        <input id="defaultInput" class="form-control" type="text"
                            value="{{ mb_convert_case(\Carbon\Carbon::parse($blog->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, 'UTF-8') }}"
                            disabled>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- / Content -->
@endsection()